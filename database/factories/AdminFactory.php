<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\AdminStatusEnum;
use App\Models\Admin;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @mixin Factory<Admin>
 * @extends Factory<Admin> */
class AdminFactory extends Factory
{
    protected $model = Admin::class;

    public function definition(): array
    {
        return [
            'remember_token' => Str::random(10),
            'status' => AdminStatusEnum::ACTIVE,
            'password' => 'password',
            // 'email_verified_at' => Carbon::now()->toString(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'image' => $this->faker->imageUrl(),
            'name' => $this->faker->name(),
        ];
    }
}
