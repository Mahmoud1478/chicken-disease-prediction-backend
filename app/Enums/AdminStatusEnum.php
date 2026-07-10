<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Utilities\HasOperations;
use App\Enums\Utilities\Labelable;

enum AdminStatusEnum: string
{
    use HasOperations , Labelable;

    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case BLOCKED = 'blocked';

    public function badge(): string
    {
        return '<span class="kt-badge kt-badge-outline kt-badge-'.$this->color().'">'.$this->label().'</span>';
    }

    public function color(): string
    {
        return $this->metronicColor();
    }

    public function metronicColor(): string
    {
        return match ($this) {
            self::ACTIVE => 'success',
            self::INACTIVE => 'warning',
            self::BLOCKED => 'danger',
        };
    }

    public function isBlocked(): bool
    {
        return $this->is(self::BLOCKED);
    }

    public function isActive(): bool
    {

        return $this->is(self::ACTIVE);
    }

    public function isInactive(): bool
    {
        return $this->is(self::INACTIVE);
    }
}
