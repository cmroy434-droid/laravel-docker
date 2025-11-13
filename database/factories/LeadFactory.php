<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LeadFactory extends Factory
{
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'assigned_to' => User::factory(),
            'stage' => fake()->randomElement(['new','contacted','won','lost']),
            'notes' => fake()->sentence(8),
        ];
    }
}
