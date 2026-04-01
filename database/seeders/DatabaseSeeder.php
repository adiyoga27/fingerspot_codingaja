<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Super Admin
        User::firstOrCreate(
            ['email' => 'superadmin@fingerspot.local'],
            [
                'name' => 'Super Administrator',
                'role' => 'superadmin',
                'password' => Hash::make('password123'),
            ]
        );

        // Create Demo User
        User::firstOrCreate(
            ['email' => 'user@fingerspot.local'],
            [
                'name' => 'Demo User',
                'role' => 'user',
                'password' => Hash::make('password123'),
            ]
        );
    }
}
