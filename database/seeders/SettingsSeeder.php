<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

final class SettingsSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $settingsConfig = config('settings');

        foreach ($settingsConfig as $settings) {
            foreach ($settings as $key => $setting) {
                if (isset($setting['default']) && $setting['default'] !== '') {
                    $value = $setting['default'];

                    if (isset($setting['type']) && $setting['type'] === 'file' && $value) {
                        $filePath = public_path($value);
                        if (file_exists($filePath)) {
                            $value = Storage::disk('public')->put('settings', new File($filePath));
                        } else {
                            $value = null;
                        }
                    }

                    if ($value !== null) {
                        Setting::setValue($key, $value);
                    }
                }
            }
        }

        Artisan::call('cache:clear');
    }
}
