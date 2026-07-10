<?php

declare(strict_types=1);

namespace Lib\API\DOC\Attributes;

use Attribute;
use Lib\API\DOC\Contracts\BaseField;

#[Attribute]
readonly class Documentable
{
    public function __construct(
        public BaseField $field
    ) {}
}
