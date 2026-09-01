<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Tagihan {{ $period }}</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 11px; color: #1f2937; }
        h1 { font-size: 16px; margin-bottom: 0; }
        .muted { color: #6b7280; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { padding: 5px 4px; text-align: left; }
        thead th { border-bottom: 1px solid #d1d5db; }
        tbody td { border-bottom: 1px solid #f3f4f6; }
        .text-right { text-align: right; }
        .total-row td { font-weight: bold; border-top: 1px solid #d1d5db; }
    </style>
</head>
<body>
    <h1>Rekap Tagihan Bulanan</h1>
    <p class="muted">Periode {{ $period }}</p>

    <table>
        <thead>
            <tr>
                <th>Kamar</th>
                <th>Penghuni</th>
                <th class="text-right">Total</th>
                <th class="text-right">Dibayar</th>
                <th class="text-right">Sisa</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoices as $invoice)
                <tr>
                    <td>{{ $invoice->lease->room->code }}</td>
                    <td>{{ $invoice->lease->tenant->name }}</td>
                    <td class="text-right">{{ rupiah($invoice->total) }}</td>
                    <td class="text-right">{{ rupiah($invoice->paid_total) }}</td>
                    <td class="text-right">{{ rupiah($invoice->remaining()) }}</td>
                    <td>{{ match($invoice->status) { 'paid' => 'Lunas', 'partial' => 'Sebagian', default => 'Belum Bayar' } }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="2">Total Keseluruhan</td>
                <td class="text-right">{{ rupiah($grandTotal) }}</td>
                <td colspan="3"></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
