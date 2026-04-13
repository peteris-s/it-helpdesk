<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('secret'),
            'role' => 'user',
        ]);

        // IT staff / admin user
        User::factory()->create([
            'name' => 'IT Staff',
            'email' => 'admin@example.test',
            'password' => bcrypt('secret'),
            'role' => 'it_staff',
        ]);
    }
}
