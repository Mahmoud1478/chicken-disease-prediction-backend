<?php

declare(strict_types=1);

namespace Lib\API\DOC\Contracts;

abstract class Response
{
    public function __construct(protected null|string|BaseField $data = null) {}

    abstract public function toArray(?BaseField $field): BaseField;

    final public function getData(): null|BaseField|string
    {
        return $this->data;
    }
}
