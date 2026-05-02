<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CreateAdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat admin user jika belum ada
        User::firstOrCreate(
            ['email' => 'syamilathalla21@gmail.com'],
            [
                'name' => 'Admin Hotel',
                'password' => Hash::make('password123'), // Ganti dengan password yang aman
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}
