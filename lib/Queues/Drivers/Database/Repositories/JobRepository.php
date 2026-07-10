<?php

declare(strict_types=1);

namespace Lib\Queues\Drivers\Database\Repositories;

use Illuminate\Database\Query\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Lib\Queues\Contracts\JobRepositoryInterface;
use Lib\Queues\Drivers\Database\Helpers\Query;
use stdClass;

class JobRepository implements JobRepositoryInterface
{
    /**
     * {@inheritDoc}
     */
    public function paginate(int $perPage, array $wheres = [], array $queueName = ['default'], ?array $orderBy = null): LengthAwarePaginator
    {
        return DB::table('jobs')
            ->when($orderBy, function ($query, $orderBy) {
                foreach ($orderBy as $order) {
                    $query->orderBy(...$order);
                }

                return $query;
            })
            ->when($wheres, function (Builder $query, array $wheres): Builder {
                Query::parseWheres($query, $wheres);

                return $query;
            })
            ->whereIn('queue', $queueName)
            ->paginate($perPage);
    }

    /**
     * {@inheritDoc}
     */
    public function findById(string $id, array $queueName = ['default']): ?stdClass
    {
        $job = DB::table('jobs')->where('id', $id)->first();

        return $job ?? null;
    }

    /**
     * {@inheritDoc}
     */
    public function truncate(): void
    {
        DB::table('jobs')->truncate();
    }

    /**
     * {@inheritDoc}
     */
    public function deleteWhere(array $wheres, array $queueName = ['default']): bool
    {
        $query = DB::table('jobs')->whereIn('queue', $queueName);
        Query::parseWheres($query, $wheres);

        return $query->delete() > 0;
    }

    /**
     * {@inheritDoc}
     */
    public function delete(string $id, array $queueName = ['default']): bool
    {
        return DB::table('jobs')->where('id', $id)->delete() > 0;
    }

    /**
     * {@inheritDoc}
     */
    public function countWithGroupBy(array $queueName = ['default'], array $wheres = [], array $groupBys = []): Collection
    {
        $query = DB::table('jobs')
            ->when($groupBys !== [], fn ($query) => $query->addSelect($groupBys)->groupBy($groupBys))
            ->selectRaw('COUNT(*) as count')
            ->whereIn('queue', $queueName);
        Query::parseWheres($query, $wheres);

        return $query->get();
    }

    /**
     * {@inheritDoc}
     */
    public function get(?int $limit = null, array $queueName = ['default'], array $wheres = [], ?array $orderBy = null): Collection
    {
        return DB::table('jobs')
            ->when($limit, fn ($query, $limit) => $query->limit($limit))
            ->when($wheres, function (Builder $query, array $wheres): Builder {
                Query::parseWheres($query, $wheres);

                return $query;
            })
            ->when($orderBy, function ($query, $orderBy) {
                foreach ($orderBy as $order) {
                    $query->orderBy(...$order);
                }

                return $query;
            })
            ->whereIn('queue', $queueName)
            ->get();
    }

    /**
     * {@inheritDoc}
     */
    public function count(array $queueName = ['default'], array $wheres = []): int
    {
        $query = DB::table('jobs')
            ->whereIn('queue', $queueName);
        Query::parseWheres($query, $wheres);

        return $query->count();
    }

    /**
     * {@inheritDoc}
     */
    public function avg(string $column, array $wheres = [], array $queueName = ['default']): ?float
    {
        $query = DB::table('jobs')
            ->whereIn('queue', $queueName);
        Query::parseWheres($query, $wheres);

        $avg = $query->avg($column);

        return $avg !== null ? (float) $avg : null;
    }
}
