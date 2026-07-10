<?php

declare(strict_types=1);

namespace Lib\Queues\Contracts;

interface FailedJobRepositoryInterface extends JobCrudInterface
{
    /**
     * Retry failed jobs by their UUIDs.
     *
     * @param  array<int, string>  $uuids
     */
    public function retry(array $uuids): bool;
}
