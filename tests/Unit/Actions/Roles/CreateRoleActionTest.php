<?php

declare(strict_types=1);

use App\Actions\Roles\CreateRoleAction;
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
});

it('creates a role with the admin guard inside an ActionResult', function (): void {
    $dto = new RoleDTO(name: 'Manager');

    $result = resolve(CreateRoleAction::class)->handle($dto);

    expect($result)
        ->toBeInstanceOf(ActionResult::class)
        ->errors->toBeNull()
        ->data->toBeInstanceOf(Role::class);

    expect($result->data)
        ->name->toBe('Manager')
        ->guard_name->toBe('admin');

    $this->assertDatabaseHas('roles', ['name' => 'Manager', 'guard_name' => 'admin']);
});

it('syncs permissions when provided', function (): void {
    $dto = new RoleDTO(
        name: 'Editor',
        permissions: $this->permissions->pluck('name')->toArray(),
    );

    $role = resolve(CreateRoleAction::class)->handle($dto)->data;

    expect($role->permissions)->toHaveCount(3);
});

it('does not attach permissions when permissions is null', function (): void {
    $dto = new RoleDTO(name: 'No-perms');

    $role = resolve(CreateRoleAction::class)->handle($dto)->data;

    expect($role->permissions)->toHaveCount(0);
});

it('does not attach permissions when permissions is an empty array', function (): void {
    $dto = new RoleDTO(name: 'Empty-perms', permissions: []);

    $role = resolve(CreateRoleAction::class)->handle($dto)->data;

    expect($role->permissions)->toHaveCount(0);
});
