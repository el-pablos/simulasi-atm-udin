<?php

namespace App\Policies;

use App\Models\Simulation;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SimulationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Simulation $simulation): bool
    {
        // Admin bisa lihat semua, user lain hanya milik sendiri
        return $user->isAdmin() || $simulation->user_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Admin dan operator bisa buat simulasi
        return $user->canManageSimulations();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Simulation $simulation): bool
    {
        return $user->isAdmin() || $simulation->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Simulation $simulation): bool
    {
        return $user->isAdmin() || $simulation->user_id === $user->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Simulation $simulation): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Simulation $simulation): bool
    {
        return $user->isAdmin();
    }
}
