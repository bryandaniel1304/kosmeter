<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Tagihan {{ $invoice->lease->room->code }} {{ $invoice->period_label }}</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #1f2937; }
        h1 { font-size: 16px; margin-bottom: 0; }
        .muted { color: #6b7280; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { padding: 6px 4px; text-align: left; }
        thead th { border-bottom: 1px solid #d1d5db; }
        tbody td { border-bottom: 1px solid #f3f4f6; }
        .text-right { text-align: right; }
        .total-row td { font-weight: bold; border-top: 1px solid #d1d5db; }
    </style>
</head>
<body>
    <h1>{{ $invoice->lease->room->property->name }}</h1>
    <p class="muted">Tagihan Bulanan — Kamar {{ $invoice->lease->room->code }} — Periode {{ $invoice->period_label }}</p>

    <p>
        <strong>{{ $invoice->lease->tenant->name }}</strong><br>
        Terbit: {{ tanggal_indo($invoice->issued_at) }}<br>
        Jatuh tempo: {{ tanggal_indo($invoice->due_date) }}
    </p>

    <table>
        <thead>
            <tr>
                <th>Rincian</th>
                <th class="text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->lines as $line)
                <tr>
                    <td>
                        {{ $line->description }}
                        @if ($line->meterReading)
                            <br><span class="muted">Meteran: {{ $line->meterReading->previous_value }} &rarr; {{ $line->meterReading->reading_value }} ({{ $line->meterReading->usage_value }} kWh)</span>
                        @endif
                    </td>
                    <td class="text-right">{{ rupiah($line->amount) }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td>Total</td>
                <td class="text-right">{{ rupiah($invoice->total) }}</td>
            </tr>
            <tr>
                <td>Sudah Dibayar</td>
                <td class="text-right">{{ rupiah($invoice->paid_total) }}</td>
            </tr>
            <tr class="total-row">
                <td>Sisa</td>
                <td class="text-right">{{ rupiah($invoice->remaining()) }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
