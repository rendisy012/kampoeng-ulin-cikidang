<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Inisialisasi Role (Disatukan menjadi 'admin' dan 'user')
        $roleAdmin = Role::create([
            'name' => 'admin',
            'display_name' => 'Administrator Kampoeng Ulin',
        ]);

        $roleUser = Role::create([
            'name' => 'user',
            'display_name' => 'Customer / Visitor',
        ]);

        // 2. Akun Default Administrator Pusat (Mengelola Web, Resto, & Villa)
        User::create([
            'role_id' => $roleAdmin->id,
            'name' => 'Administrator Utama',
            'email' => 'admin@kampoengulin.com',
            'phone_number' => '085817149715',
            'password' => Hash::make('password123'),
            'is_active' => true,
        ]);

        // 3. Akun Sample Customer / User
        User::create([
            'role_id' => $roleUser->id,
            'name' => 'Pengunjung Kampoeng Ulin',
            'email' => 'user@gmail.com',
            'phone_number' => '081234567890',
            'password' => Hash::make('password123'),
            'is_active' => true,
        ]);
    }
}