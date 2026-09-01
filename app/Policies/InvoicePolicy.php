<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Invoice $invoice): bool
    {
        return true;
    }

    /**
     * Menerbitkan tagihan bulanan hanya untuk owner.
     */
    public function create(User $user): bool
    {
        return $user->isOwner();
    }

    /**
     * Hanya owner yang boleh mengubah atau menghapus tagihan yang sudah terbit.
     */
    public function update(User $user, Invoice $invoice): bool
    {
        return $user->isOwner();
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        return $user->isOwner();
    }
}
