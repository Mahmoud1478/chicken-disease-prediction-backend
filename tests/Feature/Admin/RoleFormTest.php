<?php

declare(strict_types=1);

use App\Models\Admin;
use App\Models\Role;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

beforeEach(function (): void {
    Permission::query()->firstOrCreate(['name' => 'create roles', 'guard_name' => 'admin']);
    Permission::query()->firstOrCreate(['name' => 'update roles', 'guard_name' => 'admin']);

    $this->assignablePermission = Permission::query()->firstOrCreate(['name' => 'view settings', 'guard_name' => 'admin']);
});

it('creates a role when the actor is authorized', function (): void {
    $actor = Admin::factory()->create();
    $actor->givePermissionTo('create roles');

    Livewire::actingAs($actor, 'admin')
        ->test('admin::roles.form')
        ->set('form.name', 'New Role')
        ->set('form.permissions', [$this->assignablePermission->id])
        ->call('save')
        ->assertDispatched('redirect');

    $this->assertDatabaseHas('roles', [
        'name' => 'New Role',
        'guard_name' => 'admin',
    ]);
});

it('denies creating a role when the actor lacks permission', function (): void {
    $actor = Admin::factory()->create();

    Livewire::actingAs($actor, 'admin')
        ->test('admin::roles.form')
        ->set('form.name', 'New Role')
        ->set('form.permissions', [$this->assignablePermission->id])
        ->call('save')
        ->assertForbidden();

    $this->assertDatabaseMissing('roles', ['name' => 'New Role']);
});

it('prefills the form and updates a role when the actor is authorized', function (): void {
    $actor = Admin::factory()->create();
    $actor->givePermissionTo('update roles');

    $role = Role::query()->create(['name' => 'Original Role', 'guard_name' => 'admin']);
    $role->givePermissionTo($this->assignablePermission);

    Livewire::actingAs($actor, 'admin')
        ->test('admin::roles.form', ['row' => $role])
        ->assertSet('form.name', 'Original Role')
        ->assertSet('form.permissions', [$this->assignablePermission->id])
        ->set('form.name', 'Updated Role')
        ->call('save')
        ->assertDispatched('redirect');

    $this->assertDatabaseHas('roles', [
        'id' => $role->id,
        'name' => 'Updated Role',
    ]);
});
