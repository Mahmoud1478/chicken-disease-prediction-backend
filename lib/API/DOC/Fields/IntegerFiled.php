<?php

declare(strict_types=1);

namespace Lib\API\DOC\Fields;

use Lib\API\DOC\Contracts\PrimitiveField;

readonly class IntegerFiled extends PrimitiveField
{
    /**
     * @param  array<int, string>  $rules
     */
    public function __construct(array $rules = [], string $description = '')
    {
        parent::__construct('integer', $rules, $description);
    }
}
