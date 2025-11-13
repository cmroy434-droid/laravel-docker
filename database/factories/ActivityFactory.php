<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ActivityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'user_id' => User::factory(),
            'activity_type' => fake()->randomElement(['call','meeting','email']),
            'note' => fake()->sentence(10),
            'date' => now()->subDays(rand(0, 10)),
        ];
    }
}
