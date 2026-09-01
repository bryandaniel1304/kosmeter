<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Payment $payment): bool
    {
        return true;
    }

    /**
     * Pengelola dan owner sama-sama boleh mencatat pembayaran masuk.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Koreksi/hapus pembayaran yang sudah tercatat hanya untuk owner.
     */
    public function update(User $user, Payment $payment): bool
    {
        return $user->isOwner();
    }

    public function delete(User $user, Payment $payment): bool
    {
        return $user->isOwner();
    }
}
