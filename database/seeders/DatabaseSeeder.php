<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Client;
use App\Models\Lead;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => bcrypt('Admin@123'), 'role' => 'admin']
        );

        $rep = User::firstOrCreate(
            ['email' => 'rep@example.com'],
            ['name' => 'Sales Rep', 'password' => bcrypt('Rep@123'), 'role' => 'sales_rep']
        );

        Setting::firstOrCreate([], ['audit_mode' => true, 'simulate_insecure_endpoint' => false]);

        Client::factory(10)->create()->each(function ($client) use ($rep) {
            Lead::factory()->create([
                'client_id' => $client->id,
                'assigned_to' => $rep->id,
                'stage' => ['new','contacted','won','lost'][rand(0,3)],
            ]);
            Activity::factory()->count(2)->create([
                'client_id' => $client->id,
                'user_id' => $rep->id,
            ]);
        });
    }
}
