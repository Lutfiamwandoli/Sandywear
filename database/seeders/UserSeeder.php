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
        // Create Admin User
        User::create([
            'name' => 'Admin Sandywear',
            'email' => 'admin@sandywear.com',
            'password' => Hash::make('admin123'),
            'phone' => '081234567890',
            'address' => 'Jl. Admin No. 1, Jakarta',
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create Sample Customer Users
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567891',
            'address' => 'Jl. Merdeka No. 10, Bandung',
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@example.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567892',
            'address' => 'Jl. Sudirman No. 25, Surabaya',
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Ahmad Rizki',
            'email' => 'ahmad@example.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567893',
            'address' => 'Jl. Gatot Subroto No. 15, Yogyakarta',
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);

        // Create additional random customers
        User::factory(10)->create([
            'role' => 'customer',
        ]);
    }
}
