<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();

        // Create user role and assign existing permissions
        //        $currentPermissions = Permission::all();

        Permission::query()->UpdateOrcreate(['name' => 'view settings', 'guard_name' => 'admin']);
        Permission::query()->UpdateOrcreate(['name' => 'update settings', 'guard_name' => 'admin']);

        Permission::query()->UpdateOrcreate(['name' => 'view admins', 'guard_name' => 'admin']);
        Permission::query()->UpdateOrcreate(['name' => 'list admins', 'guard_name' => 'admin']);
        Permission::query()->UpdateOrcreate(['name' => 'create admins', 'guard_name' => 'admin']);
        Permission::query()->UpdateOrcreate(['name' => 'update admins', 'guard_name' => 'admin']);
        Permission::query()->UpdateOrcreate(['name' => 'delete admins', 'guard_name' => 'admin']);

        Permission::query()->UpdateOrcreate(['name' => 'view roles', 'guard_name' => 'admin']);
        Permission::query()->UpdateOrcreate(['name' => 'list roles', 'guard_name' => 'admin']);
        Permission::query()->UpdateOrcreate(['name' => 'create roles', 'guard_name' => 'admin']);
        Permission::query()->UpdateOrcreate(['name' => 'update roles', 'guard_name' => 'admin']);
        Permission::query()->UpdateOrcreate(['name' => 'delete roles', 'guard_name' => 'admin']);

        Permission::query()->UpdateOrcreate(['name' => 'view users', 'guard_name' => 'admin']);
        Permission::query()->UpdateOrcreate(['name' => 'list users', 'guard_name' => 'admin']);
        Permission::query()->UpdateOrcreate(['name' => 'create users', 'guard_name' => 'admin']);
        Permission::query()->UpdateOrcreate(['name' => 'update users', 'guard_name' => 'admin']);
        Permission::query()->UpdateOrcreate(['name' => 'delete users', 'guard_name' => 'admin']);

        $allPermissions = Permission::query()->where('guard_name', 'admin')->get();
        $adminRole = Role::query()->firstOrCreate(['name' => 'super-admin', 'guard_name' => 'admin']);
        $adminRole->givePermissionTo($allPermissions);
    }
}
