<?php

declare(strict_types=1);

use App\Models\Role;

it('casts role attributes to their expected types', function (): void {
    $role = Role::query()->create(['name' => 'Editor', 'guard_name' => 'web'])->fresh();

    expect($role->id)->toBeInt()
        ->and($role->name)->toBeString()
        ->and($role->name)->toBe('Editor');
});

it('returns role attributes correctly from toArray', function (): void {
    $role = Role::query()->create(['name' => 'Manager', 'guard_name' => 'web']);

    $array = $role->toArray();

    expect($array)->toHaveKey('id')
        ->and($array['name'])->toBe('Manager')
        ->and($array['guard_name'])->toBe('web');
});
