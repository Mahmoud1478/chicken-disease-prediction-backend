<?php

declare(strict_types=1);

namespace Lib\API\DOC\Fields;

use Lib\API\DOC\Contracts\PrimitiveField;

readonly class StringFiled extends PrimitiveField
{
    /**
     * @param  array<int, string>  $rules
     */
    public function __construct(array $rules = [], string $description = '')
    {
        parent::__construct('string', $rules, $description);
    }
}
