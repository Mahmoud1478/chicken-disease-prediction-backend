<?php

declare(strict_types=1);

namespace Lib\API\DOC\Fields;

use Lib\API\DOC\Contracts\BaseField;
use Lib\API\DOC\Contracts\ComplexField;

readonly class ArrayFiled extends ComplexField
{
    public function __construct(public BaseField $field) {}

    public function __toString(): string
    {
        return $this->field.'[]';
    }

    /**
     * @return array<int, array<array-key, mixed>>
     */
    public function toArray(): array
    {
        return [
            $this->field->toArray(),
        ];
    }

    public function jsonSerialize(): mixed
    {
        return $this->__toString();
    }
}
