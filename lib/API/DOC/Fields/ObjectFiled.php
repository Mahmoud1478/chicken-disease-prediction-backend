<?php

declare(strict_types=1);

namespace Lib\API\DOC\Fields;

use JsonException;
use Lib\API\DOC\Contracts\BaseField;
use Lib\API\DOC\Contracts\ComplexField;

readonly class ObjectFiled extends ComplexField
{
    /**
     * @param  array<string, BaseField>  $keys
     */
    public function __construct(public array $keys) {}

    /**
     * @throws JsonException
     */
    public function __toString(): string
    {
        return json_encode($this->toArray(), JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        if ($this->keys === []) {
            return [];
        }

        return array_map(static fn ($key) => $key->toArray(), $this->keys);
    }

    public function jsonSerialize(): object
    {
        return (object) $this->toArray();
    }
}
