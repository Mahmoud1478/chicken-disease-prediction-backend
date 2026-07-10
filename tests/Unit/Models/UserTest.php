<?php

declare(strict_types=1);

use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Hash;

it('casts user attributes to their expected types', function (): void {
    $user = User::factory()->create([
        'email_verified_at' => '2024-01-01 10:00:00',
    ])->fresh();

    expect($user->id)->toBeInt()
        ->and($user->name)->toBeString()
        ->and($user->email)->toBeString()
        ->and($user->email_verified_at)->toBeInstanceOf(CarbonInterface::class)
        ->and($user->email_verified_at->toDateTimeString())->toBe('2024-01-01 10:00:00');
});

it('hashes the user password via the hashed cast', function (): void {
    $user = User::factory()->create(['password' => 'plain-text-password']);

    expect($user->password)->not->toBe('plain-text-password')
        ->and(Hash::check('plain-text-password', $user->password))->toBeTrue();
});

it('excludes hidden attributes from user toArray output', function (): void {
    $user = User::factory()->create([
        'name' => 'Jane User',
        'email' => 'jane.user@example.com',
        'phone' => '1234567890',
        'status' => 'active',
        'language' => 'en',
        'timezone' => 'UTC',
    ]);

    $array = $user->toArray();

    expect($array)
        ->not->toHaveKey('password')
        ->not->toHaveKey('remember_token')
        ->not->toHaveKey('email_verified_at')
        ->and($array['name'])->toBe('Jane User')
        ->and($array['email'])->toBe('jane.user@example.com')
        ->and($array['phone'])->toBe('1234567890')
        ->and($array['status'])->toBe('active')
        ->and($array['language'])->toBe('en')
        ->and($array['timezone'])->toBe('UTC');
});
