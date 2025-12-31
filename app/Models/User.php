<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class User extends Authenticatable
{
    use HasFactory, Notifiable, LogsActivity;

    protected $fillable = [
        'name',
        'email',
        'password',
        'usertype_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /* --------------------
       ACTIVITY LOG
    -------------------- */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'usertype_id'])
            ->logOnlyDirty()
            ->useLogName('users');
    }

    /* --------------------
       RELATIONSHIPS
    -------------------- */
    public function usertype()
    {
        return $this->belongsTo(UserType::class);
    }

    public function projectRoles()
    {
        return $this->hasMany(ProjectUserRole::class);
    }

    /* --------------------
       PERMISSION CHECK
    -------------------- */
    public function hasPermission(string $permissionKey, int $projectId): bool
    {
        // SUPERADMIN bypass
        if ($this->isSuperAdmin())
            return true;

        return $this->projectRoles()
            ->where('project_id', $projectId)
            ->whereHas('role.permissions', fn($q) => $q->where('key', $permissionKey))
            ->exists();
    }

    public function isSuperAdmin(): bool
    {
        return $this->usertype?->name === 'Super Admin';
    }

    public function isAdmin(): bool
    {
        return $this->usertype?->name === 'Super Admin';
    }




}
