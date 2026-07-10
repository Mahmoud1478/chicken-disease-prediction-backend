<?php

declare(strict_types=1);

namespace Lib\Firebase\DTO;

use Illuminate\Contracts\Support\Arrayable;

/**
 * @implements Arrayable<string, mixed>
 */
final class Message implements Arrayable
{
    /**
     * @var array{title: string, body: string, data: array<string, mixed>}
     */
    private array $data;

    /**
     * @param  array<string, mixed>  $data
     */
    public function __construct(string $title, string $body, array $data = [])
    {
        $this->data = [
            'title' => $title,
            'body' => $body,
            'data' => $data,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function make(string $title, string $body, array $data = []): self
    {
        return new self($title, $body, $data);
    }

    /**
     * @return array{title: string, body: string, data: array<string, mixed>}
     */
    public function toArray(): array
    {
        return $this->data;
    }

    public function getTitle(): string
    {
        return $this->data['title'];
    }

    public function getBody(): string
    {
        return $this->data['body'];
    }

    /**
     * @return array<string, mixed>
     */
    public function getData(): array
    {
        return $this->data['data'];
    }

    public function isValid(): bool
    {
        return $this->data['title'] !== '' && $this->data['title'] !== '0'
            && $this->data['body'] !== '' && $this->data['body'] !== '0';
    }

    public function isNotValid(): bool
    {
        return ! $this->isValid();
    }
}
