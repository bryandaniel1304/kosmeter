<?php

namespace App\Actions;

use App\Models\Invoice;

class RecalculateInvoiceStatus
{
    /**
     * Hitung ulang paid_total dan status sebuah invoice dari seluruh
     * payment yang tercatat untuknya. Dipanggil lewat PaymentObserver
     * setiap kali payment dibuat, diubah, atau dihapus.
     */
    public function execute(Invoice $invoice): void
    {
        $paidTotal = (int) $invoice->payments()->sum('amount');

        $status = match (true) {
            $paidTotal <= 0 => 'unpaid',
            $paidTotal < $invoice->total => 'partial',
            default => 'paid',
        };

        $invoice->update([
            'paid_total' => $paidTotal,
            'status' => $status,
        ]);
    }
}
