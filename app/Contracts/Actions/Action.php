<?php

declare(strict_types=1);

namespace App\Contracts\Actions;

use App\Contracts\Actions\ExecutionStrategies\TransactionalStrategy;
use Closure;
use Throwable;

/**
 * @template T
 */
abstract class Action
{
    /** @var ExecutionStrategy<T> */
    protected ExecutionStrategy $strategy;

    public function __construct()
    {
        $this->strategy = resolve(TransactionalStrategy::class);
    }

    /**
     * @param  ExecutionStrategy<T>  $strategy
     */
    final public function using(ExecutionStrategy $strategy): static
    {
        $this->strategy = $strategy;

        return $this;
    }

    /**
     * @param  Closure(): ActionResult<T>  $callback
     * @return ActionResult<T>
     *
     * @throws Throwable
     */
    protected function run(Closure $callback): ActionResult
    {
        return $this->strategy->execute($callback);
    }
}
