<?php

declare(strict_types=1);

use App\Actions\Users\CreateUserAction;
use App\Contracts\Actions\ActionResult;
use App\DTOs\Users\UserDTO;
use App\Models\User;
use Illuminate\Database\QueryException;

it('creates a user with default status, language and timezone', function (): void {
    $dto = new UserDTO(
        name: 'Jane Doe',
        email: 'jane@example.com',
        password: 'secret123',
    );

    $result = resolve(CreateUserAction::class)->handle($dto);

    expect($result)
        ->toBeInstanceOf(ActionResult::class)
        ->errors->toBeNull()
        ->data->toBeInstanceOf(User::class);

    expect($result->data)
        ->name->toBe('Jane Doe')
        ->email->toBe('jane@example.com')
        ->status->toBe('active')
        ->language->toBe('en')
        ->timezone->toBe('UTC');

    $this->assertDatabaseHas('users', ['email' => 'jane@example.com']);
});

it('rolls back the transaction when creation fails', function (): void {
    User::factory()->create(['email' => 'jane@example.com']);

    $dto = new UserDTO(
        name: 'Jane Doe',
        email: 'jane@example.com',
        password: 'secret123',
    );

    expect(fn (): mixed => resolve(CreateUserAction::class)->handle($dto))
        ->toThrow(QueryException::class);

    expect(User::query()->where('email', 'jane@example.com')->count())->toBe(1);
});
