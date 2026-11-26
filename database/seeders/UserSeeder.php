<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'Admin')->firstOrFail();
        $staffRole = Role::where('name', 'Staff')->firstOrFail();

        // Tạo tài khoản Admin
        User::updateOrCreate(
            ['email' => 'admin@selfrestaurant.com'],
            [
                'name' => 'Administrator',
                'password' => 'Admin@123456',
                'role_id' => $adminRole->id,
                'phone' => '0900000001',
                'is_active' => true,
            ]
        );

        // Tạo tài khoản Staff
        User::updateOrCreate(
            ['email' => 'staff@selfrestaurant.com'],
            [
                'name' => 'Restaurant Staff',
                'password' => 'Staff@123456',
                'role_id' => $staffRole->id,
                'phone' => '0900000002',
                'is_active' => true,
            ]
        );
    }
}
