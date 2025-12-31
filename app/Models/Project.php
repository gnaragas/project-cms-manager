<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Project extends Model
{
      use HasFactory;

      protected $fillable = [
            'client_id',
            'project_name',
            'description',
            'created_by',
            'status',
      ];

      /* --------------------
         RELATIONSHIPS
      -------------------- */
      public function client()
      {
            return $this->belongsTo(Client::class);
      }

      public function creator()
      {
            return $this->belongsTo(User::class, 'created_by');
      }

      public function roles()
      {
            return $this->hasMany(Role::class);
      }

      public function pages()
      {
            return $this->hasMany(Page::class);
      }

      public function media()
      {
            return $this->hasMany(Media::class);
      }

      // In the model that has client_id

}
