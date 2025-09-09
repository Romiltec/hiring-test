<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'name' => 'Admin User',
        ]);

        // Create supervisor user
        User::factory()->supervisor()->create([
            'email' => 'supervisor@example.com',
            'name' => 'Supervisor User',
        ]);

        // Create regular user
        User::factory()->create([
            'email' => 'user@example.com',
            'name' => 'Regular User',
        ]);

        // Create additional random users
        User::factory(5)->create();
    }
}
