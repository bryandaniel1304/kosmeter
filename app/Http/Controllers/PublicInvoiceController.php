<?php

namespace App\Http\Controllers;

use App\Models\Invoice;

class PublicInvoiceController extends Controller
{
    /**
     * Halaman publik tagihan, tanpa login. Hanya menampilkan data satu
     * lease/kamar yang bersangkutan lewat public_token miliknya.
     */
    public function show(Invoice $invoice)
    {
        $invoice->load(['lines.meterReading', 'payments', 'lease.room.property', 'lease.tenant']);

        return view('public.invoice', [
            'invoice' => $invoice,
        ]);
    }
}
