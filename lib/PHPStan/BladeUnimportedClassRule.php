<?php

declare(strict_types=1);

namespace Lib\PHPStan;

use PhpParser\Node;
use PhpParser\Node\Stmt\GroupUse;
use PhpParser\Node\Stmt\InlineHTML;
use PhpParser\Node\Stmt\Use_;
use PHPStan\Analyser\Scope;
use PHPStan\Node\FileNode;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\ShouldNotHappenException;

/**
 * Catches class references inside Blade template markup (everything after the
 * closing `?>` of a Livewire single-file component) that are written with their
 * short name but never imported via `use`.
 *
 * The PHP island at the top of a `.blade.php` file is analysed normally, but the
 * template body is parsed by php-parser as one or more `InlineHTML` nodes — raw
 * text PHPStan never type-checks. So `@if($s === FieldTypeEnum::Select)` or
 * `{{ new MyHelper()->run() }}` in the template compiles fine yet throws
 * `Class "..." not found` at runtime unless the class is in scope.
 *
 * Two reference shapes are detected (parentheses optional):
 *   - static access:   `ClassName::CONST`, `ClassName::method()`, `ClassName::class`
 *   - instantiation:   `new ClassName`, `new ClassName(...)`, `(new ClassName())->...`
 *
 * A class counts as in-scope when it is either imported (top-island `use` or an
 * in-template `@php use ...; @endphp` block — both reach the compiled view) or
 * resolvable in the global namespace, which covers built-ins (`DateTime`) and
 * Laravel's registered facade aliases (`Str`, `Route`, `Auth`, ...).
 *
 * @implements Rule<FileNode>
 */
final readonly class BladeUnimportedClassRule implements Rule
{
    public function __construct(private ReflectionProvider $reflectionProvider) {}

    public function getNodeType(): string
    {
        return FileNode::class;
    }

    /**
     * @return list<IdentifierRuleError>
     *
     * @throws ShouldNotHappenException
     */
    public function processNode(Node $node, Scope $scope): array
    {
        if (! str_ends_with($scope->getFile(), '.blade.php')) {
            return [];
        }

        $stmts = $node->getNodes();

        $inlineHtml = array_values(array_filter(
            $stmts,
            static fn (Node $stmt): bool => $stmt instanceof InlineHTML,
        ));

        $imported = $this->importedShortNames($stmts);

        foreach ($inlineHtml as $stmt) {
            $imported += $this->templateImports($stmt->value);
        }

        $errors = [];

        foreach ($inlineHtml as $stmt) {
            foreach ($this->classReferences($stmt->value) as $reference) {
                [$shortName, $lineOffset] = $reference;

                if (isset($imported[$shortName])) {
                    continue;
                }

                if ($this->reflectionProvider->hasClass($shortName)) {
                    continue;
                }

                $errors[] = RuleErrorBuilder::message(sprintf(
                    'Class %s is referenced in the Blade template but is not imported. Add `use ...\\%s;` to the component, or reference it with its fully-qualified name.',
                    $shortName,
                    $shortName,
                ))
                    ->identifier('blade.unimportedClass')
                    ->line($stmt->getStartLine() + $lineOffset)
                    ->build();
            }
        }

        return $errors;
    }

    /**
     * Short class names (last segment / alias) imported by top-island `use`
     * statements.
     *
     * @param  array<Node>  $stmts
     * @return array<string, true>
     */
    private function importedShortNames(array $stmts): array
    {
        $names = [];

        foreach ($stmts as $stmt) {
            if ($stmt instanceof Use_) {
                foreach ($stmt->uses as $use) {
                    $names[$use->getAlias()->toString()] = true;
                }
            } elseif ($stmt instanceof GroupUse) {
                foreach ($stmt->uses as $use) {
                    $names[$use->getAlias()->toString()] = true;
                }
            }
        }

        return $names;
    }

    /**
     * Short class names imported by in-template `@php use ...; @endphp` blocks,
     * which php-parser leaves inside the raw `InlineHTML` text.
     *
     * @return array<string, true>
     */
    private function templateImports(string $text): array
    {
        if (preg_match_all('/\buse\s+(?<path>[\\\\A-Za-z0-9_]+)(?:\s+as\s+(?<alias>\w+))?\s*;/', $text, $matches, PREG_SET_ORDER) === false) {
            return [];
        }

        $names = [];

        foreach ($matches as $match) {
            if (($match['alias'] ?? '') !== '') {
                $names[$match['alias']] = true;

                continue;
            }

            $segments = explode('\\', $match['path']);
            $names[end($segments)] = true;
        }

        return $names;
    }

    /**
     * Extract short class names referenced via static access (`Class::`) or
     * instantiation (`new Class`) from the template, restricted to Blade's PHP
     * regions — `{{ }}`, `{!! !!}`, `@php ... @endphp` blocks and `@directive(...)`
     * arguments. Everything else (raw HTML, `<script>` bodies, `on*=""` handlers)
     * is JavaScript or markup and must be ignored, otherwise `new ApexCharts()` or
     * `new InputEvent()` would be mistaken for PHP. Scanning line by line keeps the
     * reported line accurate without byte/character offset arithmetic.
     *
     * @return list<array{0: string, 1: int}> short name and 0-based line offset
     */
    private function classReferences(string $text): array
    {
        $references = [];
        $inPhpBlock = false;

        foreach (explode("\n", $text) as $lineOffset => $line) {
            if ($inPhpBlock) {
                $scan = $line;
                if (mb_stripos($line, '@endphp') !== false) {
                    $inPhpBlock = false;
                }
            } elseif (preg_match('/@php(?![\w(])/', $line) === 1) {
                $scan = $line;
                $inPhpBlock = mb_stripos($line, '@endphp') === false;
            } else {
                $scan = $this->inlinePhpFragments($line);
            }

            foreach ($this->namesIn($scan) as $name) {
                $references[] = [$name, $lineOffset];
            }
        }

        return $references;
    }

    /**
     * Concatenate the Blade PHP fragments found on a single line: echoes
     * (`{{ }}`, `{!! !!}`) and directive calls (`@if(...)`, `@foreach(...)`,
     * `@js(...)`, ...). One level of nested parentheses is tolerated so that
     * `@foreach(Foo::cases() as $x)` is captured whole.
     */
    private function inlinePhpFragments(string $line): string
    {
        if (preg_match_all('/\{\{.*?\}\}|\{!!.*?!!\}|@\w+\s*\((?:[^()]*|\([^()]*\))*\)/', $line, $matches) === false) {
            return '';
        }

        return implode(' ', $matches[0]);
    }

    /**
     * Short class names referenced in a PHP snippet via `Class::` or `new Class`,
     * skipping fully-qualified (`\Foo\Bar`) references.
     *
     * @return list<string>
     */
    private function namesIn(string $snippet): array
    {
        $names = [];

        // Static access: `ClassName::const|method|class`. The negative lookbehind
        // drops `\Foo::` (fully-qualified) and `$var::`/`self::`.
        if (preg_match_all('/(?<![\\\\\\w$])([A-Z]\w*)::/', $snippet, $matches) !== false) {
            foreach ($matches[1] as $name) {
                $names[$name] = true;
            }
        }

        // Instantiation: `new ClassName` (parentheses optional). The negative
        // lookahead after the name drops `new Foo\Bar` / `new \Foo` (qualified).
        if (preg_match_all('/\bnew\s+([A-Z]\w*)(?![\\\\A-Za-z0-9_])/', $snippet, $matches) !== false) {
            foreach ($matches[1] as $name) {
                $names[$name] = true;
            }
        }

        return array_keys($names);
    }
}
