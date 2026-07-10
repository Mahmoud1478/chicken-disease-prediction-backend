<?php

declare(strict_types=1);

namespace App\Contracts\Actions\ExecutionStrategies;

use App\Contracts\Actions\ActionResult;
use App\Contracts\Actions\ExecutionStrategy;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * @template T
 *
 * @implements ExecutionStrategy<T>
 */
class TransactionalStrategy implements ExecutionStrategy
{
    /**
     * @param  callable(): ActionResult<T>  $callback
     * @return ActionResult<T>
     *
     * @throws Throwable
     */
    public function execute(callable $callback): ActionResult
    {
        DB::beginTransaction();

        try {
            /**
             * @var ActionResult<T> $result
             */
            $result = $callback();
            if (! empty($result->errors)) {
                DB::rollBack();

                return $result;
            }

            DB::commit();

            return $result;
        } catch (Throwable $throwable) {
            DB::rollBack();

            throw $throwable;
        }
    }
}
