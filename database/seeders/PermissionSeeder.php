<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
      public function run(): void
      {
            $permissions = [
                  'project.view',
                  'project.create',
                  'project.edit',
                  'project.delete',

                  'page.view',
                  'page.create',
                  'page.edit',
                  'page.delete',

                  'media.upload',
                  'media.delete',

                  'user.manage',
                  'role.manage',
            ];

            foreach ($permissions as $key) {
                  Permission::firstOrCreate([
                        'key' => $key,
                  ]);
            }
      }
}
