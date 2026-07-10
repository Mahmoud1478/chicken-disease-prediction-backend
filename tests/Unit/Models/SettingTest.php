<?php

declare(strict_types=1);

use App\Models\Setting;

it('persists and retrieves setting content as a string', function (): void {
    $setting = Setting::query()->create([
        'name' => 'max_upload_size',
        'content' => '2048',
    ])->fresh();

    expect($setting->content)->toBeString()->toBe('2048');
});

it('returns setting attributes correctly from toArray', function (): void {
    $setting = Setting::query()->create([
        'name' => 'site_name',
        'content' => 'My Awesome Site',
    ]);

    $array = $setting->toArray();

    expect($array)->toHaveKey('id')
        ->toHaveKey('created_at')
        ->toHaveKey('updated_at')
        ->and($array['name'])->toBe('site_name')
        ->and($array['content'])->toBe('My Awesome Site');
});
