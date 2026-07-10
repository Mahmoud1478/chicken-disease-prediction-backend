<?php

declare(strict_types=1);

namespace Lib\API\DOC\Fields;

use Lib\API\DOC\Contracts\PrimitiveField;

readonly class BooleanFiled extends PrimitiveField
{
    /**
     * @param  array<int, string>  $rules
     */
    public function __construct(array $rules = [], string $description = '')
    {
        parent::__construct('boolean', $rules, $description);
    }
}
