<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {

        $admin = Admin::query()->firstOrCreate([
            'email' => 'admin@admin.com',
        ], [
            'name' => 'admin',
            'phone' => '123456889',
            'email' => 'admin@admin.com',
            'password' => 'password',
        ]);
        $admin->assignRole('super-admin');
    }
}
