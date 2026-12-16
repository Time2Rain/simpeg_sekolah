<?php

namespace App\Policies;

use App\Models\Galeri;
use App\Models\User;

class GaleriPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Semua user yang login bisa lihat galeri
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Galeri $galeri): bool
    {
        // Admin bisa lihat semua
        if ($user->hasRole('super_admin') || $user->hasRole('admin')) {
            return true;
        }

        // Guru hanya bisa lihat galeri yang terbit
        if ($user->hasRole('guru')) {
            return $galeri->status_publikasi === 'terbit';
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
    public function update(User $user, Galeri $galeri): bool
    {
        // Hanya admin yang bisa update
        return $user->hasRole('super_admin');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Galeri $galeri): bool
    {
        // Hanya admin yang bisa delete
        return $user->hasRole('super_admin');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Galeri $galeri): bool
    {
        return $user->hasRole('super_admin');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Galeri $galeri): bool
    {
        return $user->hasRole('super_admin');
    }
}
