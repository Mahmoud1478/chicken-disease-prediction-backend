<?php

declare(strict_types=1);

namespace Lib\Payment\Gates;

use App\Models\Payment;
use Lib\Payment\Contracts\IPaymentGate;
use Lib\Payment\DTOs\PaymentResponse;
use RuntimeException;

class TestingGate implements IPaymentGate
{
    public function pay(Payment $payment): PaymentResponse
    {
        return new PaymentResponse(
            status: 'success',
            transactionId: uniqid('test-transaction-id', true),
            driver: 'testing',
            url: route('payment.test.test', ['payment' => $payment->id]),
            payable: true,
            data: [
                'amount' => $payment->amount,
                'description' => 'Test payment',
                'payment_id' => $payment->id,
            ]
        );
    }

    public function get(string $transactionId): PaymentResponse
    {
        return new PaymentResponse(
            status: 'success',
            transactionId: $transactionId,
            driver: 'testing',
            url: '',
            payable: true,
            data: [
                'amount' => 100,
                'description' => 'Test payment',
            ]
        );
    }

    public function refund(string $transactionId): PaymentResponse
    {
        throw new RuntimeException('unimplemented method refund() in TestingGate');
    }
}
