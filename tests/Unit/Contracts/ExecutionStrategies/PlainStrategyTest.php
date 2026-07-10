<?php

declare(strict_types=1);

use App\Contracts\Actions\ActionResult;
use App\Contracts\Actions\ExecutionStrategies\PlainStrategy;

test(/**
 * @throws Throwable
 */ 'it executes callback and returns result', function (): void {
    $strategy = new PlainStrategy;
    $expectedData = ['key' => 'value'];

    $result = $strategy->execute(fn (): ActionResult => new ActionResult(data: $expectedData));

    expect($result)->toBeInstanceOf(ActionResult::class)
        ->and($result->errors)->toBeNull()
        ->and($result->data)->toBe($expectedData);
});

test(/**
 * @throws Throwable
 */ /**
 * @throws Throwable
 */ 'it returns result with errors when callback returns errors', function (): void {
    $strategy = new PlainStrategy;
    $errors = ['field' => 'Error message'];

    $result = $strategy->execute(fn (): ActionResult => new ActionResult(errors: $errors));

    expect($result)->toBeInstanceOf(ActionResult::class)
        ->and($result->errors)->toBe($errors)
        ->and($result->data)->toBeNull();
});

test('it propagates exceptions thrown by callback', function (): void {
    $strategy = new PlainStrategy;

    expect(/**
     * @throws Throwable
     */ static fn (): ActionResult => $strategy->execute(function (): void {
        throw new RuntimeException('Test exception');
    }))->toThrow(RuntimeException::class, 'Test exception');
});
