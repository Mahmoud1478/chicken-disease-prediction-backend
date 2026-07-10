<?php

declare(strict_types=1);

namespace Lib\Payment\DTOs;

use Illuminate\Contracts\Support\Arrayable;

/**
 * @implements Arrayable<string, mixed>
 */
final readonly class PaymentResponse implements Arrayable
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function __construct(
        private string $status,
        private string $transactionId,
        private string $driver,
        private string $url,
        private bool $payable,
        private array $data = [],
        private ?string $message = null,

    ) {}

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getTransactionId(): string
    {
        return $this->transactionId;
    }

    public function getDriver(): string
    {
        return $this->driver;
    }

    /**
     * @return array<string, mixed>
     */
    public function getData(): array
    {
        return $this->data;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function isPayable(): bool
    {
        return $this->payable;
    }

    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'transaction_id' => $this->transactionId,
            'driver' => $this->driver,
            'url' => $this->url,
            'payable' => $this->payable,
            'data' => $this->data,
            'message' => $this->message,
        ];
    }
}
