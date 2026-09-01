<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

class InvoicePdfController extends Controller
{
    public function show(Invoice $invoice): Response
    {
        $this->authorize('view', $invoice);

        $invoice->load(['lines.meterReading', 'payments', 'lease.room.property', 'lease.tenant']);

        $pdf = Pdf::loadView('pdf.invoice', ['invoice' => $invoice]);

        return $pdf->stream("tagihan-{$invoice->lease->room->code}-{$invoice->period_label}.pdf");
    }

    public function monthlyRecap(string $period): Response
    {
        $this->authorize('viewAny', Invoice::class);

        $invoices = Invoice::query()
            ->with(['lease.room.property', 'lease.tenant', 'lines'])
            ->where('period_label', $period)
            ->orderBy('id')
            ->get();

        $pdf = Pdf::loadView('pdf.monthly-recap', [
            'period' => $period,
            'invoices' => $invoices,
            'grandTotal' => $invoices->sum('total'),
        ]);

        return $pdf->stream("rekap-tagihan-{$period}.pdf");
    }
}
