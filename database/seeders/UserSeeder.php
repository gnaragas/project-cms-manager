<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\UserType;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = Role::where('name', 'SUPERADMIN')->first();
        $superAdminType = UserType::where('name', 'Super Admin')->first();

        User::firstOrCreate(
            ['email' => 'gnaragas@yaahoo.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('11111111'),
                'usertype_id' => $superAdminType->id,
            ]
        );
    }
}
