<?php

namespace App\Policies;

use App\Models\Property;
use App\Models\User;

class PropertyPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Property $property): bool
    {
        return true;
    }

    /**
     * Hanya owner yang boleh mengubah tarif listrik/air properti.
     */
    public function update(User $user, Property $property): bool
    {
        return $user->isOwner();
    }
}
