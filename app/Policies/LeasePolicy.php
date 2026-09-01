<?php

namespace App\Policies;

use App\Models\Lease;
use App\Models\User;

class LeasePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Lease $lease): bool
    {
        return true;
    }

    /**
     * Kelola kontrak sewa (harga sewa, deposit, tanggal) hanya untuk owner.
     */
    public function create(User $user): bool
    {
        return $user->isOwner();
    }

    public function update(User $user, Lease $lease): bool
    {
        return $user->isOwner();
    }

    public function delete(User $user, Lease $lease): bool
    {
        return $user->isOwner();
    }
}
