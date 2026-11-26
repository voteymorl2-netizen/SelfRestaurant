<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(
            ['name' => 'Admin'],
            ['description' => 'Quản trị viên hệ thống']
        );

        Role::firstOrCreate(
            ['name' => 'Staff'],
            ['description' => 'Nhân viên nhà hàng']
        );

        Role::firstOrCreate(
            ['name' => 'Chef'],
            ['description' => 'Đầu bếp nhà hàng']
        );
    }
}
