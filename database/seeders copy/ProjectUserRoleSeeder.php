<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProjectUserRole;
use App\Models\User;
use App\Models\Project;
use App\Models\Role;

class ProjectUserRoleSeeder extends Seeder
{
      public function run(): void
      {
            $user = User::where('email', 'superadmin@example.com')->first();
            $project = Project::first();
            $role = Role::where('name', 'SUPERADMIN')->first();

            ProjectUserRole::firstOrCreate([
                  'user_id' => $user->id,
                  'project_id' => $project->id,
                  'role_id' => $role->id,
            ]);
      }
}
