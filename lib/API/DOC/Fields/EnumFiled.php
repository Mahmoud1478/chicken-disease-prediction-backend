<?php

declare(strict_types=1);

namespace Lib\API\DOC\Fields;

use Lib\API\DOC\Contracts\PrimitiveField;
use RuntimeException;

readonly class EnumFiled extends PrimitiveField
{
    /**
     * @param  array<int, string>  $rules
     */
    public function __construct(string $enum, array $rules = [], string $description = '')
    {
        throw_unless(class_exists($enum), RuntimeException::class, sprintf('Class %s does not exist', $enum));

        $rules[] = 'in:'.implode(',', array_map(static fn ($e) => $e->value, $enum::cases()));
        parent::__construct('string', $rules, $description);
    }
}
