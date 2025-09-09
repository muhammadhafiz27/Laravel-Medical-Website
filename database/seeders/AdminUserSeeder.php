<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User; // Pastikan Anda mengimpor model User
use Illuminate\Support\Facades\Hash; // Penting untuk meng-hash password

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek apakah user dengan email/username ini sudah ada untuk menghindari duplikasi
        if (User::where('email', 'admin@example.com')->doesntExist()) {
            User::create([
                'name' => 'Super Admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('12345678'),
            ]);

            $this->command->info('Admin user created successfully!'); 
        } else {
            $this->command->info('Admin user already exists.');
        }
    }
}