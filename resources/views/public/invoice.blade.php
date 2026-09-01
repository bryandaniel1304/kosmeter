<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tagihan {{ $invoice->lease->room->code }} {{ $invoice->period_label }} - KOSMETER</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100 min-h-screen py-6 px-4 font-sans">
    <div class="max-w-md mx-auto space-y-4">
        <div class="text-center">
            <div class="text-lg font-bold text-gray-800">{{ $invoice->lease->room->property->name }}</div>
            <div class="text-sm text-gray-500">Tagihan Bulanan</div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5 space-y-4">
            <div class="flex justify-between items-start">
                <div>
                    <div class="text-xs text-gray-500">Kamar &middot; Periode</div>
                    <div class="font-semibold">{{ $invoice->lease->room->code }} &middot; {{ $invoice->period_label }}</div>
                    <div class="text-sm text-gray-500">{{ $invoice->lease->tenant->name }}</div>
                </div>
                <span @class([
                    'px-2 py-1 rounded-full text-xs font-medium',
                    'bg-green-100 text-green-700' => $invoice->status === 'paid',
                    'bg-yellow-100 text-yellow-700' => $invoice->status === 'partial',
                    'bg-red-100 text-red-700' => $invoice->status === 'unpaid',
                ])>
                    {{ ['paid' => 'Lunas', 'partial' => 'Bayar Sebagian', 'unpaid' => 'Belum Bayar'][$invoice->status] }}
                </span>
            </div>

            <div class="border-t pt-3 space-y-2">
                @foreach ($invoice->lines as $line)
                    <div class="text-sm">
                        <div class="flex justify-between">
                            <span>{{ $line->description }}</span>
                            <span>{{ rupiah($line->amount) }}</span>
                        </div>
                        @if ($line->meterReading)
                            <div class="text-xs text-gray-400 mt-0.5">
                                Meteran bulan lalu: <strong>{{ $line->meterReading->previous_value }}</strong>
                                &rarr; bulan ini: <strong>{{ $line->meterReading->reading_value }}</strong>
                                ({{ $line->meterReading->usage_value }} kWh)
                            </div>
                            @if ($line->meterReading->photo_path)
                                <a href="{{ \Illuminate\Support\Facades\Storage::url($line->meterReading->photo_path) }}" target="_blank">
                                    <img src="{{ \Illuminate\Support\Facades\Storage::url($line->meterReading->photo_path) }}"
                                        alt="Foto meteran" class="mt-2 rounded-lg border max-h-40 object-cover">
                                </a>
                            @endif
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="border-t pt-3 space-y-1 text-sm">
                <div class="flex justify-between font-bold text-base"><span>Total</span><span>{{ rupiah($invoice->total) }}</span></div>
                <div class="flex justify-between text-green-700"><span>Sudah Dibayar</span><span>{{ rupiah($invoice->paid_total) }}</span></div>
                @if ($invoice->remaining() > 0)
                    <div class="flex justify-between text-red-600 font-semibold text-base"><span>Sisa Tagihan</span><span>{{ rupiah($invoice->remaining()) }}</span></div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5 text-center space-y-2">
            <p class="text-xs text-gray-500">Pindai untuk membuka halaman ini lagi</p>
            <div class="flex justify-center">
                {!! QrCode::size(140)->generate(url()->current()) !!}
            </div>
        </div>
    </div>
</body>
</html>
