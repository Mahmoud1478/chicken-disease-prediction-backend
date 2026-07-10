<?php

declare(strict_types=1);

namespace Lib\API\DOC;

/**
 * Configuration class for application queue settings.
 * This class allows setting and getting permissions and callbacks related to queue management.
 */
class APIDocConfig
{
    /**
     * Middlewares to be applied to queue routes.
     *
     * @var array<int, string>
     */
    private static array $middlewares = [];

    private static string $prefix = 'docs/api';

    /**
     * @param  array<int, string>  $middlewares
     */
    public static function setMiddlewares(array $middlewares): void
    {
        self::$middlewares = $middlewares;
    }

    public static function getPrefix(): string
    {
        return self::$prefix;
    }

    public static function setPrefix(string|callable $prefix): void
    {
        self::$prefix = is_callable($prefix) ? $prefix() : $prefix;
    }

    /**
     * @return array<int, string>
     */
    public static function getMiddlewares(): array
    {
        return self::$middlewares;
    }
}
