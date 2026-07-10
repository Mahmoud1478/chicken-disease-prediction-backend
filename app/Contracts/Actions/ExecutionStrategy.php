<?php

declare(strict_types=1);

namespace App\Contracts\Actions;

/**
 * @template T
 */
interface ExecutionStrategy
{
    /**
     * @param  callable(): ActionResult<T>  $callback
     * @return ActionResult<T>
     */
    public function execute(callable $callback): ActionResult;
}
