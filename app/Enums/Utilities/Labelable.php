<?php

declare(strict_types=1);

namespace App\Enums\Utilities;

trait Labelable
{
    public function label(): string
    {
        return trans('enums.'.$this->value);
    }
}
