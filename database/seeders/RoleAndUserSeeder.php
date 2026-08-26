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
        // 1. Inisialisasi Role
        $roleAdminWeb = Role::create([
            'name' => 'admin_web',
            'display_name' => 'Super Admin Web',
        ]);

        $roleAdminVilla = Role::create([
            'name' => 'admin_villa',
            'display_name' => 'Admin Reservasi Villa',
        ]);

        $roleAdminResto = Role::create([
            'name' => 'admin_resto',
            'display_name' => 'Admin Restoran & Food Court',
        ]);

        $roleUser = Role::create([
            'name' => 'user',
            'display_name' => 'Customer / Visitor',
        ]);

        // 2. Akun Default Super Admin Web
        User::create([
            'role_id' => $roleAdminWeb->id,
            'name' => 'Super Admin Web',
            'email' => 'adminweb@kampoengulin.com',
            'phone_number' => '085817149715',
            'password' => Hash::make('password123'),
            'is_active' => true,
        ]);

        // 3. Akun Default Admin Reservasi Villa
        User::create([
            'role_id' => $roleAdminVilla->id,
            'name' => 'Admin Reservasi Villa',
            'email' => 'adminvilla@kampoengulin.com',
            'phone_number' => '085817149715',
            'password' => Hash::make('password123'),
            'is_active' => true,
        ]);

        // 4. Akun Default Admin Restoran
User::create([
    'role_id' => $roleAdminResto->id,
    'name' => 'Admin Restoran & Food Court',
    'email' => 'adminresto@kampoengulin.com',
    'phone_number' => '085817149715',
    'password' => Hash::make('password123'),
    'is_active' => true,
]);

        // 5. Akun Sample Customer / User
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