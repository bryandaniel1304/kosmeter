<?php

namespace App\Actions;

use App\Models\Invoice;

class BuildWhatsappMessage
{
    /**
     * Susun pesan WhatsApp berisi rincian tagihan dan link publiknya.
     */
    public function execute(Invoice $invoice): string
    {
        $lease = $invoice->lease;
        $room = $lease->room;
        $tenant = $lease->tenant;
        $link = route('publik.tagihan', $invoice->public_token);

        $lines = [
            "Halo {$tenant->name},",
            '',
            "Berikut tagihan kamar {$room->code} periode {$invoice->period_label}:",
        ];

        foreach ($invoice->lines as $line) {
            $lines[] = "- {$line->description}: ".rupiah($line->amount);
        }

        $lines[] = '';
        $lines[] = 'Total: '.rupiah($invoice->total);

        if ($invoice->paid_total > 0) {
            $lines[] = 'Sudah dibayar: '.rupiah($invoice->paid_total);
            $lines[] = 'Sisa: '.rupiah($invoice->remaining());
        }

        $lines[] = '';
        $lines[] = "Detail & bukti foto meteran: {$link}";
        $lines[] = '';
        $lines[] = 'Terima kasih.';

        return implode("\n", $lines);
    }

    /**
     * Buat URL wa.me siap klik dari nomor telepon dan isi tagihan.
     */
    public function toWhatsappUrl(Invoice $invoice): string
    {
        $phone = preg_replace('/\D/', '', (string) $invoice->lease->tenant->phone);

        if (str_starts_with($phone, '0')) {
            $phone = '62'.substr($phone, 1);
        }

        return 'https://wa.me/'.$phone.'?text='.urlencode($this->execute($invoice));
    }
}
