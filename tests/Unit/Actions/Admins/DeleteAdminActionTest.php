<?php

declare(strict_types=1);

use App\Actions\Admins\DeleteAdminAction;
use App\Contracts\Actions\ActionResult;
use App\Models\Admin;

it('deletes the admin and returns an empty ActionResult', function (): void {
    $admin = Admin::factory()->create();

    $result = resolve(DeleteAdminAction::class)->handle($admin);

    expect($result)
        ->toBeInstanceOf(ActionResult::class)
        ->errors->toBeNull()
        ->data->toBeNull();

    $this->assertDatabaseMissing('admins', ['id' => $admin->id]);
});

it('removes only the targeted admin', function (): void {
    $target = Admin::factory()->create();
    $survivor = Admin::factory()->create();

    resolve(DeleteAdminAction::class)->handle($target);

    $this->assertDatabaseMissing('admins', ['id' => $target->id]);
    $this->assertDatabaseHas('admins', ['id' => $survivor->id]);
});
