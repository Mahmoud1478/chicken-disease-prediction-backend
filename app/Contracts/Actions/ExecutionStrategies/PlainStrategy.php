<?php

declare(strict_types=1);

namespace App\Contracts\Actions\ExecutionStrategies;

use App\Contracts\Actions\ActionResult;
use App\Contracts\Actions\ExecutionStrategy;
use Throwable;

/**
 * @template T
 *
 * @implements ExecutionStrategy<T>
 */
class PlainStrategy implements ExecutionStrategy
{
    /**
     * @param  callable(): ActionResult<T>  $callback
     * @return ActionResult<T>
     *
     * @throws Throwable
     */
    public function execute(callable $callback): ActionResult
    {
        return $callback();
    }
}
