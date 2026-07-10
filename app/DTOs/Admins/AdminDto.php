<?php

declare(strict_types=1);

namespace App\DTOs\Admins;

use Spatie\LaravelData\Data;

class AdminDto extends Data
{
    public function __construct(
        public string $name,
        public string $email,
        public string $phone,
        public string $status,
        public ?string $password = null,
        public ?string $image = null,
        /** @var array<string> */
        public ?array $roles = null,
    ) {}
}
