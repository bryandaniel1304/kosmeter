<?php

namespace App\Exports;

use App\Models\Invoice;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MonthlyRecapExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private readonly string $periodLabel) {}

    public function collection()
    {
        return Invoice::query()
            ->with(['lease.room.property', 'lease.tenant', 'lines'])
            ->where('period_label', $this->periodLabel)
            ->orderBy('id')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Periode', 'Kamar', 'Penghuni', 'Sewa', 'Listrik (kWh)', 'Biaya Listrik',
            'Air', 'Biaya Lain', 'Total', 'Sudah Dibayar', 'Sisa', 'Status',
        ];
    }

    public function map($invoice): array
    {
        $rent = (int) $invoice->lines->where('type', 'rent')->sum('amount');
        $electricityLine = $invoice->lines->firstWhere('type', 'electricity');
        $water = (int) $invoice->lines->where('type', 'water')->sum('amount');
        $other = (int) $invoice->lines->where('type', 'other')->sum('amount');

        return [
            $invoice->period_label,
            $invoice->lease->room->code,
            $invoice->lease->tenant->name,
            $rent,
            $electricityLine?->qty ?? 0,
            $electricityLine?->amount ?? 0,
            $water,
            $other,
            $invoice->total,
            $invoice->paid_total,
            $invoice->remaining(),
            match ($invoice->status) {
                'paid' => 'Lunas',
                'partial' => 'Sebagian',
                default => 'Belum Bayar',
            },
        ];
    }
}
