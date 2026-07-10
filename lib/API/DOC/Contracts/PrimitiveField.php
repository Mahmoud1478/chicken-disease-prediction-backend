<?php

declare(strict_types=1);

namespace Lib\API\DOC\Contracts;

use ReturnTypeWillChange;

/**
 * @internal
 */
abstract readonly class PrimitiveField extends BaseField
{
    /**
     * @param  array<int, string>  $rules
     */
    public function __construct(
        protected string $type,
        protected array $rules = [],
        protected string $description = '',
    ) {}

    public function __toString(): string
    {
        return $this->type;
    }

    /**
     * @return array<string, mixed>
     */
    final public function toArray(): array
    {
        return [
            'type' => $this->type,
            'rules' => $this->rules,
            'description' => $this->description,
        ];
    }

    #[ReturnTypeWillChange]
    final public function jsonSerialize()
    {
        return $this->__toString();
    }
}
