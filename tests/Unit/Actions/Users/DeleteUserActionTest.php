<?php

declare(strict_types=1);

use App\Actions\Users\DeleteUserAction;
use App\Contracts\Actions\ActionResult;
use App\Models\User;

it('deletes the user and returns an empty ActionResult', function (): void {
    $user = User::factory()->create();

    $result = resolve(DeleteUserAction::class)->handle($user);

    expect($result)
        ->toBeInstanceOf(ActionResult::class)
        ->errors->toBeNull()
        ->data->toBeNull();

    $this->assertDatabaseMissing('users', ['id' => $user->id]);
});

it('only deletes the targeted user', function (): void {
    $target = User::factory()->create();
    $survivor = User::factory()->create();

    resolve(DeleteUserAction::class)->handle($target);

    $this->assertDatabaseMissing('users', ['id' => $target->id]);
    $this->assertDatabaseHas('users', ['id' => $survivor->id]);
});
