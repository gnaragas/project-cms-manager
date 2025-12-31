<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;



    protected $fillable = [
        'title',
        'slug',
        'layout_id',
        'content',
        'status',
        'created_by',
    ];

    // Cast content JSON to array for easier use in Blade
    protected $casts = [
        'content' => 'array',
    ];

    // Relationship to Layout
    public function layout()
    {
        return $this->belongsTo(Layout::class);
    }

    // Relationship to creator (user)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

}
