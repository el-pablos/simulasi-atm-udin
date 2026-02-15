<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@simulasi-atm.local',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
            'email_verified_at' => now(),
        ]);

        // Operator user
        User::create([
            'name' => 'Operator Simulasi',
            'email' => 'operator@simulasi-atm.local',
            'password' => Hash::make('password'),
            'role' => User::ROLE_OPERATOR,
            'email_verified_at' => now(),
        ]);

        // Pengguna user
        User::create([
            'name' => 'Pengguna Demo',
            'email' => 'user@simulasi-atm.local',
            'password' => Hash::make('password'),
            'role' => User::ROLE_PENGGUNA,
            'email_verified_at' => now(),
        ]);
    }
}
