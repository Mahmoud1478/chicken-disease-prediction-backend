<?php

declare(strict_types=1);

use App\Actions\Users\UpdateUserAction;
use App\Contracts\Actions\ActionResult;
use App\DTOs\Users\UserDTO;
use App\Models\User;

beforeEach(function (): void {
    $this->user = User::factory()->create([
        'name' => 'Original Name',
        'email' => 'original@example.com',
    ]);
});

it('updates the user attributes and returns the updated model', function (): void {
    $dto = new UserDTO(
        name: 'Updated Name',
        email: 'updated@example.com',
        password: 'new-pass',
    );

    $result = resolve(UpdateUserAction::class)->handle($this->user, $dto);

    expect($result)
        ->toBeInstanceOf(ActionResult::class)
        ->errors->toBeNull()
        ->data->toBeInstanceOf(User::class)
        ->and($result->data)
        ->name->toBe('Updated Name')
        ->email->toBe('updated@example.com');

    $this->assertDatabaseHas('users', [
        'id' => $this->user->id,
        'name' => 'Updated Name',
        'email' => 'updated@example.com',
    ]);
});

it('keeps the existing password when password is null', function (): void {
    $originalPassword = $this->user->fresh()->password;

    $dto = new UserDTO(
        name: $this->user->name,
        email: $this->user->email,
    );

    $user = resolve(UpdateUserAction::class)->handle($this->user, $dto)->data;

    expect($user->password)->toBe($originalPassword);
});

it('hashes the password when a new one is supplied', function (): void {
    $originalPassword = $this->user->fresh()->password;

    $dto = new UserDTO(
        name: $this->user->name,
        email: $this->user->email,
        password: 'fresh-secret',
    );

    $user = resolve(UpdateUserAction::class)->handle($this->user, $dto)->data;

    expect($user->password)
        ->not->toBe($originalPassword)
        ->and(password_verify('fresh-secret', $user->password))->toBeTrue();
});
