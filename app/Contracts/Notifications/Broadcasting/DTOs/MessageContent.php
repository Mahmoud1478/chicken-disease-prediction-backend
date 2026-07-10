<?php

declare(strict_types=1);

namespace App\Contracts\Notifications\Broadcasting\DTOs;

use App\Contracts\Broadcasting\IBroadcastable;

readonly class MessageContent
{
    /**
     * @param  ?array<string, mixed>  $action
     */
    public function __construct(
        public string $title,
        public string $body,
        public string $icon,
        public ?array $action = null,
        public ?IBroadcastable $causer = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'body' => $this->body,
            'icon' => $this->icon,
            'action' => $this->action,
            'causer' => [
                'id' => $this->causer?->getKey(),
                'name' => $this->causer?->getName(),
                'image' => $this->causer?->getImageUrl(),
            ],
        ];
    }
}
