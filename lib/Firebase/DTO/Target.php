<?php

declare(strict_types=1);

namespace Lib\Firebase\DTO;

use Illuminate\Contracts\Support\Arrayable;
use InvalidArgumentException;

/**
 * @implements Arrayable<string, string>
 */
final readonly class Target implements Arrayable
{
    public function __construct(private string $type, private string $value)
    {
        if (! in_array($this->type, ['topic', 'token'], true)) {
            throw new InvalidArgumentException(sprintf("Invalid Argument type  '%s' in not supported ", $this->type));
        }

    }

    public static function make(string $type, string $value): self
    {
        return new self($type, $value);
    }

    /**
     * @return array<string, string>
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'value' => $this->value,
        ];
    }

    public function isNotValid(): bool
    {
        return ! $this->isValid();
    }

    public function isValid(): bool
    {
        return ! in_array(mb_trim($this->value), ['', '0'], true);
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function getType(): string
    {
        return $this->type;
    }
}
