<?php

declare(strict_types=1);

use App\Enums\AdminStatusEnum;
use App\Models\Admin;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

beforeEach(function (): void {
    Permission::query()->firstOrCreate(['name' => 'view admins', 'guard_name' => 'admin']);
    Permission::query()->firstOrCreate(['name' => 'delete admins', 'guard_name' => 'admin']);
    Permission::query()->firstOrCreate(['name' => 'update admins', 'guard_name' => 'admin']);
});

it('deletes an admin when the actor is authorized', function (): void {
    $actor = Admin::factory()->create();
    $actor->givePermissionTo('view admins', 'delete admins');

    $target = Admin::factory()->create();

    Livewire::actingAs($actor, 'admin')
        ->test('admin::admins.table')
        ->call('destroy', $target);

    $this->assertDatabaseMissing('admins', ['id' => $target->id]);
});

it('denies deleting an admin when the actor lacks permission', function (): void {
    $actor = Admin::factory()->create();
    $actor->givePermissionTo('view admins');

    $target = Admin::factory()->create();

    Livewire::actingAs($actor, 'admin')
        ->test('admin::admins.table')
        ->call('destroy', $target)
        ->assertForbidden();

    $this->assertDatabaseHas('admins', ['id' => $target->id]);
});

it('refuses to let an admin delete itself', function (): void {
    $actor = Admin::factory()->create();
    $actor->givePermissionTo('view admins', 'delete admins');

    Livewire::actingAs($actor, 'admin')
        ->test('admin::admins.table')
        ->call('destroy', $actor);

    $this->assertDatabaseHas('admins', ['id' => $actor->id]);
});

it('bulk deletes selected admins through the delete action', function (): void {
    $actor = Admin::factory()->create();
    $actor->givePermissionTo('view admins', 'delete admins');

    $targets = Admin::factory()->count(2)->create();

    Livewire::actingAs($actor, 'admin')
        ->test('admin::admins.table')
        ->call('deleteSelected', $targets->pluck('id')->toArray());

    $targets->each(fn (Admin $target) => $this->assertDatabaseMissing('admins', ['id' => $target->id]));
});

it('updates status when the actor is authorized', function (): void {
    $actor = Admin::factory()->create();
    $actor->givePermissionTo('view admins', 'update admins');

    $target = Admin::factory()->create(['status' => AdminStatusEnum::ACTIVE]);

    Livewire::actingAs($actor, 'admin')
        ->test('admin::admins.table')
        ->call('updateStatus', $target, AdminStatusEnum::INACTIVE->value);

    $this->assertDatabaseHas('admins', ['id' => $target->id, 'status' => AdminStatusEnum::INACTIVE->value]);
});

it('denies updating status when the actor lacks permission', function (): void {
    $actor = Admin::factory()->create();
    $actor->givePermissionTo('view admins');

    $target = Admin::factory()->create(['status' => AdminStatusEnum::ACTIVE]);

    Livewire::actingAs($actor, 'admin')
        ->test('admin::admins.table')
        ->call('updateStatus', $target, AdminStatusEnum::INACTIVE->value)
        ->assertForbidden();

    $this->assertDatabaseHas('admins', ['id' => $target->id, 'status' => AdminStatusEnum::ACTIVE->value]);
});
