<?php

declare(strict_types=1);

use App\Models\Admin;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

beforeEach(function (): void {
    Permission::query()->firstOrCreate(['name' => 'create users', 'guard_name' => 'admin']);
    Permission::query()->firstOrCreate(['name' => 'update users', 'guard_name' => 'admin']);
});

it('creates a user when the actor is authorized', function (): void {
    $actor = Admin::factory()->create();
    $actor->givePermissionTo('create users');

    Livewire::actingAs($actor, 'admin')
        ->test('admin::users.form')
        ->set('form.name', 'New User')
        ->set('form.email', 'new-user@example.com')
        ->set('form.phone', '1234567890')
        ->set('form.password', 'secret123')
        ->call('save')
        ->assertDispatched('redirect');

    $this->assertDatabaseHas('users', [
        'name' => 'New User',
        'email' => 'new-user@example.com',
    ]);
});

it('denies creating a user when the actor lacks permission', function (): void {
    $actor = Admin::factory()->create();

    Livewire::actingAs($actor, 'admin')
        ->test('admin::users.form')
        ->set('form.name', 'New User')
        ->set('form.email', 'new-user@example.com')
        ->set('form.phone', '1234567890')
        ->set('form.password', 'secret123')
        ->call('save')
        ->assertForbidden();

    $this->assertDatabaseMissing('users', ['email' => 'new-user@example.com']);
});

it('prefills the form and updates a user when the actor is authorized', function (): void {
    $actor = Admin::factory()->create();
    $actor->givePermissionTo('update users');

    $user = User::factory()->create(['name' => 'Original User', 'status' => 'active'])->fresh();

    Livewire::actingAs($actor, 'admin')
        ->test('admin::users.form', ['row' => $user])
        ->assertSet('form.name', 'Original User')
        ->assertSet('form.email', $user->email)
        ->set('form.name', 'Updated User')
        ->call('save')
        ->assertDispatched('redirect');

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'Updated User',
    ]);
});
