<?php

declare(strict_types=1);

namespace App\Enums;

enum ProcessStatusEnum: string
{
    case PENDING = 'pending';
    case PROCESSING = 'processing';
    case COMPLETED = 'completed';
    case FAILED = 'failed';

    public function isPending(): bool
    {
        return $this === self::PENDING;
    }

    public function isProcessing(): bool
    {
        return $this === self::PROCESSING;
    }

    public function isCompleted(): bool
    {
        return $this === self::COMPLETED;
    }

    public function isFailed(): bool
    {
        return $this === self::FAILED;
    }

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
        return match ($this) {
            self::PENDING => 'secondary',
            self::PROCESSING => 'info',
            self::COMPLETED => 'success',
            self::FAILED => 'danger',
        };
    }

    public function label(): string
    {
        return trans('dashboard.'.$this->value);
    }
}
