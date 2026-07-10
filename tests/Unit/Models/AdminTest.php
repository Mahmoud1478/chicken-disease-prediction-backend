<?php

declare(strict_types=1);

use App\Enums\AdminStatusEnum;
use App\Models\Admin;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Hash;

it('casts admin attributes to their expected types', function (): void {
    $admin = Admin::factory()->create([
        'status' => AdminStatusEnum::INACTIVE,
        'email_verified_at' => '2024-01-01 10:00:00',
    ])->fresh();

    expect($admin->status)->toBeInstanceOf(AdminStatusEnum::class)
        ->and($admin->status)->toBe(AdminStatusEnum::INACTIVE)
        ->and($admin->email_verified_at)->toBeInstanceOf(CarbonInterface::class)
        ->and($admin->email_verified_at->toDateTimeString())->toBe('2024-01-01 10:00:00');
});

it('hashes the admin password via the hashed cast', function (): void {
    $admin = Admin::factory()->create(['password' => 'plain-text-password']);

    expect($admin->password)->not->toBe('plain-text-password')
        ->and(Hash::check('plain-text-password', $admin->password))->toBeTrue();
});

it('excludes hidden attributes from admin toArray output', function (): void {
    $admin = Admin::factory()->create([
        'name' => 'Jane Admin',
        'phone' => '1234567890',
        'email' => 'jane.admin@example.com',
        'status' => AdminStatusEnum::ACTIVE,
    ]);

    $array = $admin->toArray();

    expect($array)
        ->not->toHaveKey('password')
        ->not->toHaveKey('remember_token')
        ->not->toHaveKey('image_url')
        ->and($array['name'])->toBe('Jane Admin')
        ->and($array['phone'])->toBe('1234567890')
        ->and($array['email'])->toBe('jane.admin@example.com')
        ->and($array['status'])->toBe(AdminStatusEnum::ACTIVE->value);
});
