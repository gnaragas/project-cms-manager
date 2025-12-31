<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
      public function run(): void
      {
            $this->call([
                  UserTypeSeeder::class,
                  RoleSeeder::class,
                  PermissionSeeder::class,
                  UserSeeder::class,
                  //ProjectSeeder::class,
                  //ProjectUserRoleSeeder::class,
            ]);
      }
}
