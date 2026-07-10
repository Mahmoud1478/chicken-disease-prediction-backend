<?php

declare(strict_types=1);

namespace App\DTOs\Admins;

use Spatie\LaravelData\Data;

class AdminRoleDto extends Data
{
    public function __construct(
        public string $name,
        /** @var array<int> */
        public array $permissions = [],
    ) {}
}
