<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UserType;

class UserTypeSeeder extends Seeder
{
      public function run(): void
      {
            $types = [
                  'Super Admin',
                  'Owner',
                  'Manager',
                  'Accounting',
                  'Client',
            ];

            foreach ($types as $type) {
                  UserType::firstOrCreate([
                        'name' => $type,
                  ]);
            }
      }
}
