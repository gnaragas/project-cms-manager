<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\User;

class ProjectSeeder extends Seeder
{
      public function run(): void
      {
            Project::firstOrCreate([
                  'name' => 'Main Project',
            ], [
                  'description' => 'Default system project',
                  'created_by' => User::first()?->id,
            ]);
      }
}
