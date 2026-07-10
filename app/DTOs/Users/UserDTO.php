<?php

declare(strict_types=1);

namespace App\DTOs\Users;

use Spatie\LaravelData\Data;

class UserDTO extends Data
{
    public function __construct(
        public string $name,
        public string $email,
        public ?string $phone = null,
        public string $status = 'active',
        public string $language = 'en',
        public string $timezone = 'UTC',
        public ?string $password = null,
    ) {}
}
