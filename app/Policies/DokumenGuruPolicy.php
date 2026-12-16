<?php

namespace App\Policies;

use App\Models\DokumenGuru;
use App\Models\User;

class DokumenGuruPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Admin bisa lihat semua, Guru hanya bisa lihat milik sendiri
        return $user->hasRole('super_admin') || $user->hasRole('guru');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, DokumenGuru $dokumenGuru): bool
    {
        // Admin bisa lihat semua, Guru hanya bisa lihat milik sendiri
        if ($user->hasRole('super_admin')) {
            return true;
        }

        if ($user->hasRole('guru')) {
            return $dokumenGuru->guru_id === $user->guru?->id;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Hanya admin yang bisa create
        return $user->hasRole('super_admin');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, DokumenGuru $dokumenGuru): bool
    {
        // Hanya admin yang bisa update
        return $user->hasRole('super_admin');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, DokumenGuru $dokumenGuru): bool
    {
        // Hanya admin yang bisa delete
        return $user->hasRole('super_admin');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, DokumenGuru $dokumenGuru): bool
    {
        return $user->hasRole('super_admin');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, DokumenGuru $dokumenGuru): bool
    {
        return $user->hasRole('super_admin');
    }
}
