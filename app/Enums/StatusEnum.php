<?php

declare(strict_types=1);

namespace App\Enums;

enum StatusEnum: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function badge(): string
    {
        return $this->badgeBootstrap5();
    }

    public function badgeBootstrap5(): string
    {
        return '<span class="badge text-white bg-'.$this->color().'">'.$this->label().'</span>';
    }

    public function color(): string
    {
        return $this->metronic8Color();
    }

    public function metronicColor(): string
    {
        return match ($this) {
            self::Approved => 'success',
            self::Pending => 'warning',
            self::Rejected => 'destructive',
        };
    }

    public function metronic8Color(): string
    {
        return match ($this) {
            self::Approved => 'success',
            self::Pending => 'warning',
            self::Rejected => 'danger',
        };
    }

    public function label(): string
    {
        return trans('dashboard.'.$this->value);
    }

    public function badgeMentonic9(): string
    {
        return '<span class="kt-badge kt-badge-outline kt-badge-'.$this->color().'">'.$this->label().'</span>';
    }

    public function isPending(): bool
    {
        return $this === self::Pending;
    }

    public function isApproved(): bool
    {
        return $this === self::Approved;
    }

    public function isRejected(): bool
    {
        return $this === self::Rejected;
    }
}
