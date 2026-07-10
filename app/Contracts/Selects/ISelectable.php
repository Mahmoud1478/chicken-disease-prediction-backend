<?php

declare(strict_types=1);

namespace App\Contracts\Selects;

interface ISelectable
{
    /**
     * @return array<string, mixed>
     */
    public function toSelect(): array;
}
