<?php

namespace App\Policies;

use App\Models\MeterReading;
use App\Models\User;

class MeterReadingPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, MeterReading $meterReading): bool
    {
        return true;
    }

    /**
     * Pengelola dan owner sama-sama boleh mencatat pembacaan meteran.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Koreksi pembacaan yang sudah tersimpan hanya untuk owner.
     */
    public function update(User $user, MeterReading $meterReading): bool
    {
        return $user->isOwner();
    }

    public function delete(User $user, MeterReading $meterReading): bool
    {
        return $user->isOwner();
    }
}
