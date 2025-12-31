<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Layout extends Model
{

      protected $fillable = [
            'layout_name',
            'description',
            'blade_path',
            'status',
      ];

      public function pages()
      {
            return $this->belongsToMany(Page::class, 'page_layouts')
                  ->withPivot(['is_used', 'created_by'])
                  ->withTimestamps();
      }



}

