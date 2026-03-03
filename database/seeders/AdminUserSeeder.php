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
        $managerRole = Role::firstOrCreate(['name' => 'Manager', 'guard_name' => 'web']);
        $adminRole = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $accountantRole = Role::firstOrCreate(['name' => 'Accountant', 'guard_name' => 'web']);
        $employeeRole = Role::firstOrCreate(['name' => 'Employee', 'guard_name' => 'web']);

        // Create Super Admin User
        $user = User::firstOrCreate(
            ['email' => 'admin@freemate.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'timezone' => 'UTC',
                'locale' => 'en',
            ]
        );
        $user->assignRole($role);

        // Create Manager User
        $user = User::create([
            'name' => 'Manager',
            'email' => 'manager@freemate.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'timezone' => 'UTC',
            'locale' => 'en',
        ]);
        $user->assignRole($managerRole);

        // Create Admin User
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@freemate.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'timezone' => 'UTC',
            'locale' => 'en',
        ]);
        $user->assignRole($adminRole);

        // Create Accountant User
        $user = User::create([
            'name' => 'Accountant',
            'email' => 'accountant@freemate.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'timezone' => 'UTC',
            'locale' => 'en',
        ]);
        $user->assignRole($accountantRole);

        // Create Employee User
        $user = User::create([
            'name' => 'Employee',
            'email' => 'employee@freemate.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'timezone' => 'UTC',
            'locale' => 'en',
        ]);
        $user->assignRole($employeeRole);
    }
}
