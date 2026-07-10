<?php

declare(strict_types=1);

use App\Contracts\Actions\ActionResult;
use App\Contracts\Actions\ExecutionStrategies\TransactionalStrategy;
use Illuminate\Support\Facades\DB;

test('it commits transaction when callback succeeds', function (): void {
    $strategy = new TransactionalStrategy;
    $expectedData = ['key' => 'value'];

    DB::shouldReceive('beginTransaction')->once();
    DB::shouldReceive('commit')->once();
    DB::shouldReceive('rollBack')->never();

    $result = $strategy->execute(fn (): ActionResult => new ActionResult(data: $expectedData));

    expect($result)->toBeInstanceOf(ActionResult::class)
        ->and($result->errors)->toBeNull()
        ->and($result->data)->toBe($expectedData);
});

test(/**
 * @throws Throwable
 */ 'it rolls back transaction when callback returns errors', function (): void {
    $strategy = new TransactionalStrategy;
    $errors = ['field' => 'Error message'];

    DB::shouldReceive('beginTransaction')->once();
    DB::shouldReceive('rollBack')->once();
    DB::shouldReceive('commit')->never();

    $result = $strategy->execute(fn (): ActionResult => new ActionResult(errors: $errors));

    expect($result)->toBeInstanceOf(ActionResult::class)
        ->and($result->errors)->toBe($errors)
        ->and($result->data)->toBeNull();
});

test('it rolls back transaction and rethrows exception when callback throws', function (): void {
    $strategy = new TransactionalStrategy;

    DB::shouldReceive('beginTransaction')->once();
    DB::shouldReceive('rollBack')->once();
    DB::shouldReceive('commit')->never();

    expect(/**
     * @throws Throwable
     */ static fn (): ActionResult => $strategy->execute(function (): void {
        throw new RuntimeException('Test exception');
    }))->toThrow(RuntimeException::class, 'Test exception');
});

test(/**
 * @throws Throwable
 */ /**
 * @throws Throwable
 */ 'it commits when result has empty errors array', function (): void {
    $strategy = new TransactionalStrategy;
    $expectedData = ['key' => 'value'];

    DB::shouldReceive('beginTransaction')->once();
    DB::shouldReceive('commit')->once();
    DB::shouldReceive('rollBack')->never();

    $result = $strategy->execute(fn (): ActionResult => new ActionResult(errors: [], data: $expectedData));

    expect($result)->toBeInstanceOf(ActionResult::class)
        ->and($result->errors)->toBe([])
        ->and($result->data)->toBe($expectedData);
});
