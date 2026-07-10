<?php

declare(strict_types=1);

namespace Lib\Queues;

use Closure;
use Illuminate\Contracts\Auth\Authenticatable;

/**
 * Configuration class for application queue settings.
 * This class allows setting and getting permissions and callbacks related to queue management.
 */
class AppQueueConfig
{
    /**
     * The permission name for managing queues.
     */
    private static string $permissionManageQueues = 'manage-queues';

    /**
     *  A callback to determine if a user has permission to manage queues.
     *  The callback should accept a user object and return a boolean.
     *
     * @var ?Closure(Authenticatable): bool
     */
    private static ?Closure $permissionManageQueuesCallback = null;

    /**
     * Middlewares to be applied to queue routes.
     *
     * @var array<int, string>
     */
    private static array $middlewares = [
        'auth',
    ];

    /**
     * Queues to be managed.
     *
     * @var array<int, string>
     */
    private static array $queues = [
        'default',
    ];

    private static string $prefix = 'app-queues';

    /**
     * A callback to determine if a user has permission to manage queues.
     * The callback should accept a user object and return a boolean.
     *
     * @return ?Closure(Authenticatable): bool
     */
    public static function getPermissionManageQueuesCallback(): ?Closure
    {
        return self::$permissionManageQueuesCallback;
    }

    public static function setPermissionManageQueuesCallback(Closure $permissionManageQueuesCallback): void
    {
        self::$permissionManageQueuesCallback = $permissionManageQueuesCallback;
    }

    /**
     * Get the permission name for managing queues.
     */
    public static function getPermissionManageQueues(): string
    {
        return self::$permissionManageQueues;
    }

    /**
     * Set the permission name for managing queues.
     */
    public static function setPermissionManageQueues(string $permissionManageQueues): void
    {
        self::$permissionManageQueues = $permissionManageQueues;
    }

    /**
     * @return array<int, string>
     */
    public static function getMiddlewares(): array
    {
        return self::$middlewares;
    }

    /**
     * @param  array<int, string>  $middlewares
     */
    public static function setMiddlewares(array $middlewares): void
    {
        self::$middlewares = $middlewares;
    }

    /**
     * @return array<int, string>
     */
    public static function getQueues(): array
    {
        return self::$queues;
    }

    /**
     * @param  array<int, string>  $queues
     */
    public static function setQueues(array $queues): void
    {
        self::$queues = $queues;
    }

    public static function getPrefix(): string
    {
        return self::$prefix;
    }

    public static function setPrefix(string|callable $prefix): void
    {
        self::$prefix = is_callable($prefix) ? $prefix() : $prefix;
    }
}
