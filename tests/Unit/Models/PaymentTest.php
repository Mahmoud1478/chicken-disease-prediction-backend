<?php

declare(strict_types=1);

use App\Enums\Payment\PaymentDriverEnum;
use App\Enums\Payment\PaymentStatusEnum;
use App\Models\Payment;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Str;

it('casts payment attributes to their expected types', function (): void {
    $user = User::factory()->create();

    $payment = Payment::query()->create([
        'user_id' => $user->id,
        'transaction_id' => 'txn_123',
        'amount' => '150.75',
        'currency' => 'USD',
        'driver' => PaymentDriverEnum::Testing->value,
        'status' => PaymentStatusEnum::Pending->value,
        'request' => ['foo' => 'bar'],
        'response' => ['ok' => true],
        'extra' => ['note' => 'test'],
        'product_type' => User::class,
        'product_id' => (string) $user->id,
    ])->fresh();

    expect($payment->id)->toBeString()
        ->and(Str::isUuid($payment->id))->toBeTrue()
        ->and($payment->transaction_id)->toBeString()->toBe('txn_123')
        ->and($payment->amount)->toBeFloat()->toBe(150.75)
        ->and($payment->currency)->toBeString()->toBe('USD')
        ->and($payment->request)->toBe(['foo' => 'bar'])
        ->and($payment->response)->toBe(['ok' => true])
        ->and($payment->extra)->toBe(['note' => 'test'])
        ->and($payment->driver)->toBeInstanceOf(PaymentDriverEnum::class)
        ->and($payment->driver)->toBe(PaymentDriverEnum::Testing)
        ->and($payment->status)->toBeInstanceOf(PaymentStatusEnum::class)
        ->and($payment->status)->toBe(PaymentStatusEnum::Pending);
});

it('casts the reviewed_at attribute to a carbon instance', function (): void {
    $payment = new Payment();
    $payment->forceFill(['reviewed_at' => '2024-01-01 10:00:00']);

    expect($payment->reviewed_at)->toBeInstanceOf(CarbonInterface::class)
        ->and($payment->reviewed_at->toDateTimeString())->toBe('2024-01-01 10:00:00');
});

it('returns payment attributes correctly from toArray', function (): void {
    $user = User::factory()->create();

    $payment = Payment::query()->create([
        'user_id' => $user->id,
        'currency' => 'USD',
        'driver' => PaymentDriverEnum::Testing->value,
        'status' => PaymentStatusEnum::Pending->value,
        'product_type' => User::class,
        'product_id' => (string) $user->id,
    ]);

    $array = $payment->toArray();

    expect($array['currency'])->toBe('USD')
        ->and($array['driver'])->toBe(PaymentDriverEnum::Testing->value)
        ->and($array['status'])->toBe(PaymentStatusEnum::Pending->value)
        ->and($array['product_type'])->toBe(User::class)
        ->and($array['product_id'])->toBe((string) $user->id);
});
