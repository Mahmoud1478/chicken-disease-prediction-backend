<?php

declare(strict_types=1);

use App\Models\Admin;
use App\Models\Role;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

beforeEach(function (): void {
    Permission::query()->firstOrCreate(['name' => 'view roles', 'guard_name' => 'admin']);
    Permission::query()->firstOrCreate(['name' => 'delete roles', 'guard_name' => 'admin']);
});

it('deletes a role when the actor is authorized', function (): void {
    $actor = Admin::factory()->create();
    $actor->givePermissionTo('view roles', 'delete roles');

    $role = Role::query()->create(['name' => 'Deletable Role', 'guard_name' => 'admin']);

    Livewire::actingAs($actor, 'admin')
        ->test('admin::roles.table')
        ->call('destroy', $role);

    $this->assertDatabaseMissing('roles', ['id' => $role->id]);
});

it('denies deleting a role when the actor lacks permission', function (): void {
    $actor = Admin::factory()->create();
    $actor->givePermissionTo('view roles');

    $role = Role::query()->create(['name' => 'Protected Role', 'guard_name' => 'admin']);

    Livewire::actingAs($actor, 'admin')
        ->test('admin::roles.table')
        ->call('destroy', $role)
        ->assertForbidden();

    $this->assertDatabaseHas('roles', ['id' => $role->id]);
});
