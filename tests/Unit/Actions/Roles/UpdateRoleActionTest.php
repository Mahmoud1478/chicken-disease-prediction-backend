<?php

declare(strict_types=1);

use App\Actions\Roles\UpdateRoleAction;
use App\Contracts\Actions\ActionResult;
use App\DTOs\Roles\RoleDTO;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function (): void {
    $this->permissions = collect([
        Permission::query()->firstOrCreate(['name' => 'view_dashboard', 'guard_name' => 'admin']),
        Permission::query()->firstOrCreate(['name' => 'manage_orders', 'guard_name' => 'admin']),
        Permission::query()->firstOrCreate(['name' => 'manage_products', 'guard_name' => 'admin']),
    ]);

    $this->role = Role::query()->create([
        'name' => 'Original Role',
        'guard_name' => 'admin',
    ]);
    $this->role->syncPermissions($this->permissions->take(1)->all());
});

it('updates the role name and returns it inside an ActionResult', function (): void {
    $dto = new RoleDTO(name: 'Updated Role');

    $result = resolve(UpdateRoleAction::class)->handle($this->role, $dto);

    expect($result)
        ->toBeInstanceOf(ActionResult::class)
        ->errors->toBeNull()
        ->data->toBeInstanceOf(Role::class);

    expect($result->data->name)->toBe('Updated Role');

    $this->assertDatabaseHas('roles', ['id' => $this->role->id, 'name' => 'Updated Role']);
});

it('syncs permissions when provided', function (): void {
    $dto = new RoleDTO(
        name: $this->role->name,
        permissions: $this->permissions->pluck('name')->toArray(),
    );

    $role = resolve(UpdateRoleAction::class)->handle($this->role, $dto)->data;

    expect($role->permissions)->toHaveCount(3);
});

it('reduces permissions when fewer are passed', function (): void {
    $dto = new RoleDTO(
        name: $this->role->name,
        permissions: $this->permissions->take(2)->pluck('name')->toArray(),
    );

    $role = resolve(UpdateRoleAction::class)->handle($this->role, $dto)->data;

    expect($role->permissions)->toHaveCount(2);
});

it('keeps existing permissions when permissions is null', function (): void {
    $dto = new RoleDTO(name: 'Renamed');

    $role = resolve(UpdateRoleAction::class)->handle($this->role, $dto)->data;

    expect($role->permissions)->toHaveCount(1);
});

it('removes all permissions when an empty array is passed', function (): void {
    $dto = new RoleDTO(name: $this->role->name, permissions: []);

    $role = resolve(UpdateRoleAction::class)->handle($this->role, $dto)->data;

    expect($role->permissions)->toHaveCount(0);
});
