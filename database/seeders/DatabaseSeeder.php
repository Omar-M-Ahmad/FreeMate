<?php

namespace Database\Seeders;

use App\Models\Client;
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
        // Create Admin User
        $this->call(AdminUserSeeder::class);

        // Create Client User for Portal Testing
        Client::create([
            'name' => 'Test Client',
            'email' => 'client@test.com',
            'password' => bcrypt('password'), // Password is required for login
            'currency_code' => 'SAR',
            'preferred_language' => 'ar',
            'uuid' => \Illuminate\Support\Str::uuid(),
        ]);
    }
}
