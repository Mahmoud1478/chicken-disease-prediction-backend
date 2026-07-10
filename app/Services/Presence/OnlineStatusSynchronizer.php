<?php

declare(strict_types=1);

namespace App\Services\Presence;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Translates presence-channel membership into `online` flags on the underlying
 * model tables. Presence identifiers follow the `{type}-{id}` convention
 * (e.g. `admin-5`), where the pluralized type resolves to the table name.
 */
final class OnlineStatusSynchronizer
{
    /**
     * Flag every supplied member as online using one batched query per table.
     *
     * @param  list<string>  $identifiers
     * @return int Number of rows transitioned to online.
     */
    public function markAllOnline(array $identifiers): int
    {
        return $this->groupByTable($identifiers)
            ->reduceWithKeys(fn (int $carry, array $ids, int|string $table): int => $carry + DB::table((string) $table)
                ->whereIn('id', $ids)
                ->where('online', false)
                ->update(['online' => true]), 0);
    }

    /**
     * Flag a single member as online. No-op when already online.
     */
    public function markOnline(string $identifier): int
    {
        return $this->setOnline($identifier, true);
    }

    /**
     * Flag a single member as offline. No-op when already offline.
     */
    public function markOffline(string $identifier): int
    {
        return $this->setOnline($identifier, false);
    }

    private function setOnline(string $identifier, bool $online): int
    {
        [$table, $id] = $this->resolve($identifier);

        return DB::table($table)
            ->where('id', $id)
            ->where('online', ! $online)
            ->update(['online' => $online]);
    }

    /**
     * Group raw identifiers into `[table => [id, ...]]`.
     *
     * @param  list<string>  $identifiers
     * @return Collection<int|string, array<int, string>>
     */
    private function groupByTable(array $identifiers): Collection
    {
        return collect($identifiers)
            ->groupBy(fn (string $identifier): string => $this->resolve($identifier)[0])
            ->map(fn (Collection $group): array => $group
                ->map(fn (string $identifier): string => $this->resolve($identifier)[1])
                ->all());
    }

    /**
     * Split a `{type}-{id}` identifier into a `[table, id]` pair.
     *
     * @return array{0: string, 1: string}
     */
    private function resolve(string $identifier): array
    {
        [$type, $id] = explode('-', $identifier, 2);

        return [str($type)->plural()->toString(), $id];
    }
}
