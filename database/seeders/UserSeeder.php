<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin (hanya buat jika belum ada)
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Contoh Staff
        User::firstOrCreate(
            ['email' => 'staff1@gmail.com'],
            [
                'name' => 'Staff 1',
                'password' => Hash::make('staff123'),
                'role' => 'staff',
            ]
        );

        User::firstOrCreate(
            ['email' => 'staff2@gmail.com'],
            [
                'name' => 'Staff 2',
                'password' => Hash::make('staff123'),
                'role' => 'staff',
            ]
        );
    }
}
