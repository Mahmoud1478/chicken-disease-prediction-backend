<?php

declare(strict_types=1);

namespace App\Enums\Payment;

use App\Enums\Utilities\Collectable;
use App\Enums\Utilities\HasOperations;
use Lib\Payment\Contracts\IPaymentGate;
use Lib\Payment\Facade\Payment;

enum PaymentDriverEnum: string
{
    use Collectable;
    use HasOperations;

    case Testing = 'testing';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $driver) => $driver->value, self::cases());
    }

    /**
     * @return array<int, string>
     */
    public static function availableValues(): array
    {
        $available = array_filter(self::cases(), static fn (self $driver): bool => $driver->isAvailable());

        return array_map(static fn (self $driver): string => $driver->value, $available);
    }

    public function isAvailable(): bool
    {
        return match ($this) {
            self::Testing => ! app()->isProduction(),
        };
    }

    /**
     * @return array{driver: string, label: string, logo: string}
     */
    public function toArray(): array
    {
        return [
            'driver' => $this->value,
            'label' => $this->label(),
            'logo' => $this->logo(),
        ];
    }

    public function label(): string
    {
        return trans('payments.drivers.'.$this->name);
    }

    public function logo(): string
    {
        return match ($this) {

            self::Testing => asset('images/payments/testing.svg'),

        };
    }

    public function getDriver(): IPaymentGate
    {
        return Payment::driver($this->value);
    }
}
