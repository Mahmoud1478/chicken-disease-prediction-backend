<?php

declare(strict_types=1);

use App\Actions\Admins\UpdateAdmin;
use App\Contracts\Actions\ActionResult;
use App\DTOs\Admins\AdminDto;
use App\Enums\AdminStatusEnum;
use App\Models\Admin;
use Spatie\Permission\Models\Role;

beforeEach(function (): void {
    $this->role = Role::query()->firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'admin']);
    $this->otherRole = Role::query()->firstOrCreate(['name' => 'Manager', 'guard_name' => 'admin']);

    $this->admin = Admin::factory()->create([
        'name' => 'Original Admin',
        'status' => AdminStatusEnum::ACTIVE,
    ]);
    $this->admin->assignRole($this->role);
});

it('updates the admin attributes and returns the updated model', function (): void {
    $dto = new AdminDto(
        name: 'Updated Admin',
        email: 'updated@example.com',
        phone: '9999999999',
        status: AdminStatusEnum::INACTIVE->value,
        roles: [$this->role->name],
    );

    $result = resolve(UpdateAdmin::class)->handle($this->admin, $dto);

    expect($result)
        ->toBeInstanceOf(ActionResult::class)
        ->data->toBeInstanceOf(Admin::class);

    expect($result->data)
        ->name->toBe('Updated Admin')
        ->email->toBe('updated@example.com')
        ->phone->toBe('9999999999')
        ->status->toBe(AdminStatusEnum::INACTIVE);

    $this->assertDatabaseHas('admins', [
        'id' => $this->admin->id,
        'name' => 'Updated Admin',
        'email' => 'updated@example.com',
    ]);
});

it('keeps the existing password when password is null', function (): void {
    $originalPassword = $this->admin->fresh()->password;

    $dto = new AdminDto(
        name: 'Updated Admin',
        email: $this->admin->email,
        phone: $this->admin->phone,
        status: AdminStatusEnum::ACTIVE->value,
        roles: [$this->role->name],
    );

    $admin = resolve(UpdateAdmin::class)->handle($this->admin, $dto)->data;

    expect($admin->password)->toBe($originalPassword);
});

it('keeps the existing password when password is an empty string', function (): void {
    $originalPassword = $this->admin->fresh()->password;

    $dto = new AdminDto(
        name: 'Updated Admin',
        email: $this->admin->email,
        phone: $this->admin->phone,
        status: AdminStatusEnum::ACTIVE->value,
        password: '',
        roles: [$this->role->name],
    );

    $admin = resolve(UpdateAdmin::class)->handle($this->admin, $dto)->data;

    expect($admin->password)->toBe($originalPassword);
});

it('changes the password when a new one is provided', function (): void {
    $originalPassword = $this->admin->fresh()->password;

    $dto = new AdminDto(
        name: $this->admin->name,
        email: $this->admin->email,
        phone: $this->admin->phone,
        status: AdminStatusEnum::ACTIVE->value,
        password: 'a-new-password',
        roles: [$this->role->name],
    );

    $admin = resolve(UpdateAdmin::class)->handle($this->admin, $dto)->data;

    expect($admin->password)
        ->not->toBe($originalPassword)
        ->and(password_verify('a-new-password', $admin->password))->toBeTrue();
});

it('syncs roles when roles are provided', function (): void {
    $dto = new AdminDto(
        name: $this->admin->name,
        email: $this->admin->email,
        phone: $this->admin->phone,
        status: AdminStatusEnum::ACTIVE->value,
        roles: [$this->otherRole->name],
    );

    $admin = resolve(UpdateAdmin::class)->handle($this->admin, $dto)->data;

    expect($admin->hasRole($this->otherRole->name))->toBeTrue()
        ->and($admin->hasRole($this->role->name))->toBeFalse();
});

it('keeps existing roles when roles is null', function (): void {
    $dto = new AdminDto(
        name: $this->admin->name,
        email: $this->admin->email,
        phone: $this->admin->phone,
        status: AdminStatusEnum::ACTIVE->value,
    );

    $admin = resolve(UpdateAdmin::class)->handle($this->admin, $dto)->data;

    expect($admin->hasRole($this->role->name))->toBeTrue();
});
