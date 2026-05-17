<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Organizer user
        User::create([
            'name'     => 'Organizer User',
            'email'    => 'organizer@example.com',
            'password' => Hash::make('password'),
            'role'     => 'organizer',
        ]);
    }
}
