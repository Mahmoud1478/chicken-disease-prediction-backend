<?php

declare(strict_types=1);

use App\Actions\Admins\CreateAdmin;
use App\Contracts\Actions\ActionResult;
use App\DTOs\Admins\AdminDto;
use App\Enums\AdminStatusEnum;
use App\Models\Admin;
use Spatie\Permission\Models\Role;

beforeEach(function (): void {
    $this->role = Role::query()->firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'admin']);
});

it('creates an admin and returns it inside an ActionResult', function (): void {
    $dto = new AdminDto(
        name: 'John Admin',
        email: 'admin@example.com',
        phone: '1234567890',
        status: AdminStatusEnum::ACTIVE->value,
        password: 'password123',
        roles: [$this->role->name],
    );

    $result = resolve(CreateAdmin::class)->handle($dto);

    expect($result)
        ->toBeInstanceOf(ActionResult::class)
        ->errors->toBeNull()
        ->data->toBeInstanceOf(Admin::class);

    expect($result->data)
        ->name->toBe('John Admin')
        ->email->toBe('admin@example.com')
        ->phone->toBe('1234567890')
        ->status->toBe(AdminStatusEnum::ACTIVE);

    expect($result->data->hasRole('Super Admin'))->toBeTrue();
});

it('persists the admin in the database', function (): void {
    $dto = new AdminDto(
        name: 'Persisted Admin',
        email: 'persisted@example.com',
        phone: '1112223333',
        status: AdminStatusEnum::ACTIVE->value,
        password: 'password123',
        roles: [$this->role->name],
    );

    resolve(CreateAdmin::class)->handle($dto);

    $this->assertDatabaseHas('admins', [
        'email' => 'persisted@example.com',
        'name' => 'Persisted Admin',
    ]);
});

it('hashes the admin password on creation', function (): void {
    $dto = new AdminDto(
        name: 'Hashed Admin',
        email: 'hashed@example.com',
        phone: '4445556666',
        status: AdminStatusEnum::ACTIVE->value,
        password: 'plain-password',
        roles: [$this->role->name],
    );

    $admin = resolve(CreateAdmin::class)->handle($dto)->data;

    expect($admin->password)
        ->not->toBe('plain-password')
        ->and(password_verify('plain-password', $admin->password))->toBeTrue();
});

it('stores the admin image when provided', function (): void {
    $dto = new AdminDto(
        name: 'Imaged Admin',
        email: 'imaged@example.com',
        phone: '0987654321',
        status: AdminStatusEnum::ACTIVE->value,
        password: 'password123',
        image: 'admins/jane.jpg',
        roles: [$this->role->name],
    );

    $admin = resolve(CreateAdmin::class)->handle($dto)->data;

    expect($admin->image)->toBe('admins/jane.jpg');
});

it('creates an admin with INACTIVE status', function (): void {
    $dto = new AdminDto(
        name: 'Inactive Admin',
        email: 'inactive@example.com',
        phone: '1111111111',
        status: AdminStatusEnum::INACTIVE->value,
        password: 'password123',
        roles: [$this->role->name],
    );

    $admin = resolve(CreateAdmin::class)->handle($dto)->data;

    expect($admin->status)->toBe(AdminStatusEnum::INACTIVE);
});

it('rolls back the admin creation when role assignment fails', function (): void {
    $dto = new AdminDto(
        name: 'Rollback Admin',
        email: 'rollback@example.com',
        phone: '2223334444',
        status: AdminStatusEnum::ACTIVE->value,
        password: 'password123',
        roles: ['Nonexistent Role'],
    );

    try {
        resolve(CreateAdmin::class)->handle($dto);
    } catch (Throwable) {
        // expected: role does not exist
    }

    $this->assertDatabaseMissing('admins', ['email' => 'rollback@example.com']);
});
