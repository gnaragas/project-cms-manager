<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /* =========================
       VIEW
    ========================= */

    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    public function view(User $user, User $model): bool
    {
        return $user->isSuperAdmin() || $user->isAdmin() || $user->is($model);
    }

    /* =========================
       CREATE
    ========================= */

    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    /* =========================
       UPDATE
    ========================= */

    public function update(User $user, User $model): bool
    {
        return match (true) {
            $user->isSuperAdmin() => true,
            $user->isAdmin() => true,
            default => $user->is($model),
        };
    }

    /* =========================
       DELETE
    ========================= */

    public function delete(User $user, User $model): bool
    {
        return $user->isSuperAdmin() || $user->isSuperAdmin() || $user->isAdmin();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isSuperAdmin();
    }
}
