<?php

declare(strict_types=1);

namespace Lib\WhatsApp\DTOs;

use Illuminate\Contracts\Support\Arrayable;

/**
 * Data Transfer Object representing a WhatsApp message.
 *
 * @implements Arrayable<string, mixed>
 */
final readonly class WhatsAppMessage implements Arrayable
{
    /**
     * @param  string  $text  Message text
     * @param  array<int, string>  $attachments
     */
    public function __construct(
        private string $text,
        private array $attachments = [],
    ) {}

    public function getText(): string
    {
        return $this->text;
    }

    public function toArray(): array
    {
        return [
            'text' => $this->text,
            'attachments' => $this->attachments,
        ];
    }

    /**
     * @return array<int, string>
     */
    public function getAttachments(): array
    {
        return $this->attachments;
    }
}
