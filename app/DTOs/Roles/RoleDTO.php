<?php

declare(strict_types=1);

namespace App\DTOs\Roles;

use Spatie\LaravelData\Data;

class RoleDTO extends Data
{
    /**
     * @param  array<int, int>|null  $permissions
     */
    public function __construct(
        public string $name,
        public ?array $permissions = null,
    ) {}
}
