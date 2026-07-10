<?php

declare(strict_types=1);

use App\Actions\Roles\DeleteRoleAction;
use App\Contracts\Actions\ActionResult;
use Spatie\Permission\Models\Role;

it('deletes the role and returns an empty ActionResult', function (): void {
    $role = Role::query()->create(['name' => 'Disposable', 'guard_name' => 'admin']);

    $result = resolve(DeleteRoleAction::class)->handle($role);

    expect($result)
        ->toBeInstanceOf(ActionResult::class)
        ->errors->toBeNull()
        ->data->toBeNull();

    $this->assertDatabaseMissing('roles', ['id' => $role->id]);
});

it('only deletes the targeted role', function (): void {
    $target = Role::query()->create(['name' => 'Target', 'guard_name' => 'admin']);
    $survivor = Role::query()->create(['name' => 'Survivor', 'guard_name' => 'admin']);

    resolve(DeleteRoleAction::class)->handle($target);

    $this->assertDatabaseMissing('roles', ['id' => $target->id]);
    $this->assertDatabaseHas('roles', ['id' => $survivor->id]);
});
