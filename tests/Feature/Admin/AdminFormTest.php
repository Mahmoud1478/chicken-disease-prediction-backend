<?php

declare(strict_types=1);

use App\Enums\AdminStatusEnum;
use App\Models\Admin;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function (): void {
    Permission::query()->firstOrCreate(['name' => 'create admins', 'guard_name' => 'admin']);
    Permission::query()->firstOrCreate(['name' => 'update admins', 'guard_name' => 'admin']);

    $this->assignableRole = Role::query()->firstOrCreate(['name' => 'Manager', 'guard_name' => 'admin']);
});

it('creates an admin when the actor is authorized', function (): void {
    $actor = Admin::factory()->create();
    $actor->givePermissionTo('create admins');

    Livewire::actingAs($actor, 'admin')
        ->test('admin::admins.form')
        ->set('form.name', 'New Admin')
        ->set('form.email', 'new-admin@example.com')
        ->set('form.phone', '1234567890')
        ->set('form.password', 'secret123')
        ->set('form.status', AdminStatusEnum::ACTIVE->value)
        ->set('form.roles', [$this->assignableRole->name])
        ->call('save')
        ->assertDispatched('redirect');

    $this->assertDatabaseHas('admins', [
        'name' => 'New Admin',
        'email' => 'new-admin@example.com',
    ]);
});

it('denies creating an admin when the actor lacks permission', function (): void {
    $actor = Admin::factory()->create();

    Livewire::actingAs($actor, 'admin')
        ->test('admin::admins.form')
        ->set('form.name', 'New Admin')
        ->set('form.email', 'new-admin@example.com')
        ->set('form.phone', '1234567890')
        ->set('form.password', 'secret123')
        ->set('form.status', AdminStatusEnum::ACTIVE->value)
        ->set('form.roles', [$this->assignableRole->name])
        ->call('save')
        ->assertForbidden();

    $this->assertDatabaseMissing('admins', ['email' => 'new-admin@example.com']);
});

it('prefills the form and updates an admin when the actor is authorized', function (): void {
    $actor = Admin::factory()->create();
    $actor->givePermissionTo('update admins');

    $admin = Admin::factory()->create(['name' => 'Original Admin']);
    $admin->assignRole($this->assignableRole);

    Livewire::actingAs($actor, 'admin')
        ->test('admin::admins.form', ['row' => $admin])
        ->assertSet('form.name', 'Original Admin')
        ->assertSet('form.email', $admin->email)
        ->assertSet('form.roles', [$this->assignableRole->name])
        ->set('form.name', 'Updated Admin')
        ->call('save')
        ->assertDispatched('redirect');

    $this->assertDatabaseHas('admins', [
        'id' => $admin->id,
        'name' => 'Updated Admin',
    ]);
});
