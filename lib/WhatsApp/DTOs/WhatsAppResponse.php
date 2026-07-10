<?php

declare(strict_types=1);

namespace Lib\WhatsApp\DTOs;

use Illuminate\Contracts\Support\Arrayable;

/**
 * Data Transfer Object representing a WhatsApp response.
 *
 * @implements Arrayable<string, mixed>
 */
final readonly class WhatsAppResponse implements Arrayable
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function __construct(
        private string $status,
        private string $driver,
        private array $data = [],

    ) {}

    public function getStatus(): string
    {
        return $this->status;
    }

    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'driver' => $this->driver,
            'data' => $this->data,
        ];
    }
}
