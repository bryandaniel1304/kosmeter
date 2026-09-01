<?php

namespace App\Policies;

use App\Models\Charge;
use App\Models\User;

class ChargePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Charge $charge): bool
    {
        return true;
    }

    /**
     * Kelola biaya tambahan (wifi, sampah, dll) hanya untuk owner.
     */
    public function create(User $user): bool
    {
        return $user->isOwner();
    }

    public function update(User $user, Charge $charge): bool
    {
        return $user->isOwner();
    }

    public function delete(User $user, Charge $charge): bool
    {
        return $user->isOwner();
    }
}
