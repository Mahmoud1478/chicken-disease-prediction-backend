<?php

declare(strict_types=1);

namespace App\Enums\Utilities;

use Illuminate\Support\Collection;

trait Collectable
{
    /**
     * @return Collection<int, self>
     */
    public static function collect(): Collection
    {
        /** @var Collection<int, self> $collection */
        $collection = new Collection(static::cases());

        return $collection;
    }
}
