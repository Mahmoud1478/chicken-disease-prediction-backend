<?php

declare(strict_types=1);

namespace Lib\Payment;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Manager;
use Lib\Payment\Contracts\IPaymentGate;
use Lib\Payment\Gates\TestingGate;

class PaymentManager extends Manager
{
    /**
     * {@inheritDoc}
     */
    public function getDefaultDriver(): string
    {
        return Config::string('app.payment.driver', 'testing');
    }

    /**
     * Create a driver instance.
     */
    public function createTestingDriver(): IPaymentGate
    {
        return new TestingGate;
    }
}
