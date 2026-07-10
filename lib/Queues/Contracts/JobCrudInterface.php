<?php

declare(strict_types=1);

namespace Lib\Queues\Contracts;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use stdClass;

interface JobCrudInterface
{
    /**
     * Find a job by ID.
     *
     * @param  array<int, string>  $queueName
     */
    public function findById(string $id, array $queueName = ['default']): ?stdClass;

    /**
     * Delete a job by ID.
     *
     * @param  array<int, string>  $queueName
     */
    public function delete(string $id, array $queueName = ['default']): bool;

    /**
     * Get paginated jobs.
     *
     * @param  array<int, array{0: string, 1: mixed, 2?: mixed}>  $wheres
     * @param  array<int, string>  $queueName
     * @param  array<int, array<int, string>>|null  $orderBy
     * @return LengthAwarePaginator<int, stdClass>
     */
    public function paginate(int $perPage, array $wheres = [], array $queueName = ['default'], ?array $orderBy = null): LengthAwarePaginator;

    /**
     * Get jobs with optional filtering and ordering.
     *
     * @param  array<int, string>  $queueName
     * @param  array<int, array{0: string, 1: mixed, 2?: mixed}>  $wheres
     * @param  array<int, array<int, string>>|null  $orderBy
     * @return Collection<int, stdClass>
     */
    public function get(?int $limit = null, array $queueName = ['default'], array $wheres = [], ?array $orderBy = null): Collection;

    /**
     * Count jobs with optional filtering.
     *
     * @param  array<int, string>  $queueName
     * @param  array<int, array{0: string, 1: mixed, 2?: mixed}>  $wheres
     */
    public function count(array $queueName = ['default'], array $wheres = []): int;

    /**
     * @param  array<int, string>  $queueName
     * @param  array<int, array{0: string, 1: mixed, 2?: mixed}>  $wheres
     * @param  array<int, string>  $groupBys
     * @return Collection<int, stdClass>
     */
    public function countWithGroupBy(array $queueName = ['default'], array $wheres = [], array $groupBys = []): Collection;

    /**
     * Truncate all jobs in the table.
     */
    public function truncate(): void;

    /**
     * Delete jobs based on specified conditions.
     *
     * @param  array<int, array{0: string, 1: mixed, 2?: mixed}>  $wheres
     * @param  array<int, string>  $queueName
     */
    public function deleteWhere(array $wheres, array $queueName = ['default']): bool;

    /**
     * Calculate the average of a specified column with optional filtering.
     *
     * @param  array<int, array{0: string, 1: mixed, 2?: mixed}>  $wheres
     * @param  array<int, string>  $queueName
     */
    public function avg(string $column, array $wheres = [], array $queueName = ['default']): ?float;
}
