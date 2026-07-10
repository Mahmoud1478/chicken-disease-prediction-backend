<?php

declare(strict_types=1);

namespace App\Enums\Payment;

use App\Enums\Utilities\Collectable;
use App\Enums\Utilities\HasOperations;
use App\Enums\Utilities\Stringable;

enum PaymentStatusEnum: string
{
    use Collectable, HasOperations, Stringable;

    case Pending = 'pending';
    case Accepted = 'accepted';

    case Canceled = 'canceled';
    case Rejected = 'rejected';

    /**
     * @return array<string, string>
     */
    public function toArray(): array
    {
        return [
            'label' => $this->toString(),
            'color' => $this->color(),
            'value' => $this->value,
        ];
    }

    /**
     * Get the enum color
     */
    public function color(): string
    {
        return match ($this) {
            self::Pending => 'primary',
            self::Accepted => 'success',
            self::Canceled, self::Rejected => 'danger'
        };
    }

    /**
     * Get the enum badge
     */
    public function badge(): string
    {
        return '<span class="badge badge-'.$this->color().'">'.$this->toString().'</span>';
    }

    /**
     * Get the enum label
     */
    public function label(): string
    {
        return trans('payments.status.'.$this->value);
    }

    /**
     * Check if the payment is failed
     */
    public function isFailed(): bool
    {
        return ! $this->isSuccess();
    }

    /**
     * Check if the payment is successful
     */
    public function isSuccess(): bool
    {
        return $this === self::Accepted;
    }
}
