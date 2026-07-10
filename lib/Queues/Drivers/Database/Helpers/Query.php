<?php

declare(strict_types=1);

namespace Lib\Queues\Drivers\Database\Helpers;

use Illuminate\Database\Query\Builder;

class Query
{
    /**
     * Parse where conditions and apply them to the query builder.
     *
     * @param  array<int, array{0: string, 1: mixed, 2?: mixed}>  $wheres
     */
    public static function parseWheres(Builder $builder, array $wheres): void
    {
        foreach ($wheres as $where) {
            if (count($where) === 2 && is_array($where[1])) {
                $builder->whereIn($where[0], $where[1]);

                continue;
            }

            if (count($where) === 3 && $where[1] === 'in' && is_array($where[2])) {
                $builder->whereIn($where[0], $where[2]);

                continue;
            }

            $builder->where(...$where);
        }
    }
}
