<?php

declare(strict_types=1);

namespace Lib\API\DOC\Console\Commands;

use Closure;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\File;
use JsonException;
use Lib\API\DOC\Attributes\Doc;
use Lib\API\DOC\Attributes\Documentable;
use Lib\API\DOC\Contracts\BaseField;
use Lib\API\DOC\Contracts\ComplexField;
use Lib\API\DOC\Contracts\Response;
use Lib\API\DOC\Fields\ArrayFiled;
use Lib\API\DOC\Fields\ObjectFiled;
use ReflectionClass;
use ReflectionException;
use ReflectionFunction;
use ReflectionMethod;
use RuntimeException;

#[Description('Generate API Docs in form of Json')]
#[Signature('api-docs:generate')]
class GenerateCommand extends Command
{
    /**
     * @var array<string, object>
     */
    protected static array $classes = [];

    /**
     * Execute the console command.
     *
     * @throws ReflectionException
     * @throws JsonException
     * @throws BindingResolutionException
     */
    public function handle(Router $router): int
    {
        $this->cleanFolder();
        $routesToDoc = [];
        foreach ($router->getRoutes()->getRoutes() as $route) {
            if (! str_starts_with((string) $route->uri(), 'api/')) {
                continue;
            }

            $action = $route->getAction();
            $uses = is_array($action) ? ($action['uses'] ?? null) : null;
            $attribute = match (true) {
                $uses instanceof Closure => $this->resolveClosures($uses),
                is_string($uses) => $this->resolveControllers(...explode('@', $uses)),
                default => null,
            };
            if (! $attribute instanceof Doc) {
                continue;
            }

            $auth = $this->getAuth($route->middleware());
            $ruteData = [];

            if ($auth !== '' && $auth !== '0') {
                $ruteData['headers'] = [
                    'Authorization' => $auth,
                    ...$attribute->headers,
                ];
            }

            if (! empty($attribute->body)) {
                $ruteData['body'] = $this->resolveFields($attribute->body);
            }

            if ($attribute->query instanceof BaseField) {
                $ruteData['query'] = $this->resolveFields($attribute->query);
            }

            $ruteData['response'] = $this->resolveResponse($attribute->response);

            $routesToDoc[] = [
                'group' => $attribute->group,
                'version' => $attribute->version,
                'url' => $route->uri(),
                'query' => $attribute->query,
                'description' => $attribute->description,
                'methods' => $route->methods(),
                ...$ruteData,
            ];
        }

        //        dd($routesToDoc);
        $this->generateJsons($routesToDoc);

        return 0;
    }

    /**
     * @throws ReflectionException
     */
    protected function resolveClosures(Closure $closure): ?Doc
    {
        return $this->getDocAttribute(new ReflectionFunction($closure));
    }

    protected function getDocAttribute(ReflectionMethod|ReflectionFunction $reflection): ?Doc
    {
        $attributes = $reflection->getAttributes(Doc::class);

        if ($attributes === []) {
            return null;
        }

        $attribute = $attributes[count($attributes) - 1];
        /**
         * @var Doc $newInstance
         */
        $newInstance = $attribute->newInstance();

        return $newInstance;
    }

    /**
     * @throws ReflectionException|BindingResolutionException
     */
    protected function resolveControllers(string $controller, string $method): ?Doc
    {
        return $this->getDocAttribute(
            new ReflectionMethod(
                $this->getClass($controller),
                $method
            )
        );
    }

    /**
     * @throws BindingResolutionException
     */
    protected function getClass(string $name): object
    {
        if (isset(self::$classes[$name])) {
            return self::$classes[$name];
        }

        $class = app()->make($name);
        self::$classes[$name] = $class;

        return $class;

    }

    /**
     * @param  array<int, string>  $middlewares
     */
    protected function getAuth(array $middlewares): string
    {

        foreach ($middlewares as $middleware) {
            if (preg_match('/^auth:(\w+)$/', (string) $middleware, $match)) {
                $type = match (mb_strtolower($match[1])) {
                    'base64' => 'base64',
                    'basic' => 'basic',
                    default => 'bearer',
                };

                return $type.' {token}';
            }
        }

        return '';
    }

    /**
     * @throws ReflectionException
     */
    protected function resolveFields(null|string|BaseField $body): ?BaseField
    {
        if ($body === null) {
            return null;
        }

        if ($body instanceof BaseField) {
            return $body;
        }

        return $this->resolveFieldsFromClass($body);
    }

    protected function resolveFieldsFromClass(string $data): ?BaseField
    {
        throw_unless(class_exists($data), RuntimeException::class, 'Class "'.$data.'" does not exist.');

        $class = new ReflectionClass($data);
        $attributes = $class->getAttributes(Documentable::class);
        if ($attributes === []) {
            return null;
        }

        /**
         * @var Documentable $attribute
         */
        $attribute = $attributes[count($attributes) - 1]->newInstance();

        return $attribute->field;
    }

    /**
     * @return array<string, mixed>|null
     *
     * @throws JsonException
     */
    protected function resolveResponse(?Response $response): ?array
    {
        if (! $response instanceof Response) {
            return null;
        }

        $data = $response->toArray($this->resolveFiledFromResponseObject($response->getData()));

        $result = $this->transformFiledToResponseObject($data);

        if ($result === null) {
            return null;
        }

        return is_array($result) ? $result : ['data' => $result];
    }

    protected function resolveFiledFromResponseObject(BaseField|string|null $data): ?BaseField
    {
        if ($data === null) {
            return null;
        }

        if ($data instanceof BaseField) {
            return $data;
        }

        return $this->resolveFieldsFromClass($data);
    }

    /**
     * @return array<string, mixed>|string|null
     *
     * @throws JsonException
     */
    protected function transformFiledToResponseObject(?BaseField $data): null|array|string
    {
        $x = [];
        if ($data instanceof ObjectFiled) {
            foreach ($data->keys as $key => $field) {
                if ($field instanceof ComplexField) {
                    $x[$key] = $this->transformFiledToResponseObject($field);
                } else {
                    $x[$key] = (string) $field;
                }
            }
        } elseif ($data instanceof ArrayFiled) {
            if ($data->field instanceof ComplexField) {
                $x = $this->transformFiledToResponseObject($data->field);
                $x = sprintf('array<%s>', json_encode($x, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT));
            } else {
                $x = (string) $data;
            }
        } elseif (! $data instanceof BaseField) {
            $x = null;
        } else {
            $x = (string) $data;
        }

        return $x;

    }

    /**
     * @param  array<int, array{group: string, version: int, ...}>  $routes
     */
    protected function generateJsons(array $routes): void
    {
        collect($routes)->groupBy(fn ($x): string => 'v'.$x['version'].'/'.$x['group'])->each(/**
         * @throws JsonException
         */ static function ($group, string $key): void {
            if (! file_exists(resource_path('docs/api/'.$key)) && ! mkdir($concurrentDirectory = resource_path('docs/api/'.$key), recursive: true) && ! is_dir($concurrentDirectory)) {
                throw new RuntimeException(sprintf('Directory "%s" was not created', $concurrentDirectory));
            }

            $key .= '/';
            file_put_contents(resource_path(sprintf('docs/api/%sroutes.json', $key)), json_encode($group, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT));
        });
    }

    protected function cleanFolder(): void
    {
        File::deleteDirectory(resource_path('docs'));

    }
}
