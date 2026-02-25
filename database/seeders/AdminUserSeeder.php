<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Super Admin Role
        $role = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);

        // Create Admin User
        $user = User::firstOrCreate(
            ['email' => 'admin@freemate.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'), 
                'email_verified_at' => now(),
            ]
        );

        // Assign Role to User
        $user->assignRole($role);
    }
}
