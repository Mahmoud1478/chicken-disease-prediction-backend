<?php

declare(strict_types=1);

use App\Models\Admin;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

beforeEach(function (): void {
    Permission::query()->firstOrCreate(['name' => 'view users', 'guard_name' => 'admin']);
    Permission::query()->firstOrCreate(['name' => 'delete users', 'guard_name' => 'admin']);
    Permission::query()->firstOrCreate(['name' => 'update users', 'guard_name' => 'admin']);
});

it('deletes a user when the actor is authorized', function (): void {
    $actor = Admin::factory()->create();
    $actor->givePermissionTo('view users', 'delete users');

    $target = User::factory()->create();

    Livewire::actingAs($actor, 'admin')
        ->test('admin::users.table')
        ->call('destroy', $target);

    $this->assertDatabaseMissing('users', ['id' => $target->id]);
});

it('denies deleting a user when the actor lacks permission', function (): void {
    $actor = Admin::factory()->create();
    $actor->givePermissionTo('view users');

    $target = User::factory()->create();

    Livewire::actingAs($actor, 'admin')
        ->test('admin::users.table')
        ->call('destroy', $target)
        ->assertForbidden();

    $this->assertDatabaseHas('users', ['id' => $target->id]);
});

it('bulk deletes selected users through the delete action', function (): void {
    $actor = Admin::factory()->create();
    $actor->givePermissionTo('view users', 'delete users');

    $targets = User::factory()->count(2)->create();

    Livewire::actingAs($actor, 'admin')
        ->test('admin::users.table')
        ->call('deleteSelected', $targets->pluck('id')->toArray());

    $targets->each(fn (User $target) => $this->assertDatabaseMissing('users', ['id' => $target->id]));
});

it('updates status when the actor is authorized', function (): void {
    $actor = Admin::factory()->create();
    $actor->givePermissionTo('view users', 'update users');

    $target = User::factory()->create(['status' => 'active']);

    Livewire::actingAs($actor, 'admin')
        ->test('admin::users.table')
        ->call('updateStatus', $target, 'inactive');

    $this->assertDatabaseHas('users', ['id' => $target->id, 'status' => 'inactive']);
});

it('denies updating status when the actor lacks permission', function (): void {
    $actor = Admin::factory()->create();
    $actor->givePermissionTo('view users');

    $target = User::factory()->create(['status' => 'active']);

    Livewire::actingAs($actor, 'admin')
        ->test('admin::users.table')
        ->call('updateStatus', $target, 'inactive')
        ->assertForbidden();

    $this->assertDatabaseHas('users', ['id' => $target->id, 'status' => 'active']);
});
