<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProjectUserRole extends Model
{
      use HasFactory;

      protected $fillable = [
            'user_id',
            'project_id',
            'role_id',
      ];

      public function user()
      {
            return $this->belongsTo(User::class);
      }

      public function project()
      {
            return $this->belongsTo(Project::class);
      }

      public function role()
      {
            return $this->belongsTo(Role::class);
      }


}
