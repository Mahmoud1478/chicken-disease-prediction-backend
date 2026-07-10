<?php

declare(strict_types=1);

namespace Lib\API\DOC\Contracts;

use JsonSerializable;
use Stringable;

abstract readonly class BaseField implements JsonSerializable, Stringable
{
    /**
     * @return array<array-key, mixed>
     */
    abstract public function toArray(): array;
}
