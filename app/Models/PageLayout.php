<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class PageLayout extends Pivot
{
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
