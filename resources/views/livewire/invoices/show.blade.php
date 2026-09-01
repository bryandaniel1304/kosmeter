<div>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Tagihan {{ $invoice->lease->room->code }} — {{ $invoice->period_label }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ $waUrl }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm rounded-md hover:bg-green-700">
                    Kirim WhatsApp
                </a>
                <a href="{{ route('invoices.pdf', $invoice) }}" target="_blank" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm rounded-md hover:bg-gray-50">
                    Cetak PDF
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if (session('status'))
            <div class="bg-green-50 text-green-700 border border-green-200 rounded-md px-4 py-2 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white shadow-sm rounded-lg p-6 space-y-4">
            <div class="flex justify-between text-sm text-gray-600">
                <div>
                    <p><strong>{{ $invoice->lease->tenant->name }}</strong></p>
                    <p>{{ $invoice->lease->room->code }} — {{ $invoice->lease->room->property->name }}</p>
                </div>
                <div class="text-right">
                    <p>Terbit: {{ tanggal_indo($invoice->issued_at) }}</p>
                    <p>Jatuh tempo: {{ tanggal_indo($invoice->due_date) }}</p>
                </div>
            </div>

            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b text-left text-gray-500">
                        <th class="py-2">Rincian</th>
                        <th class="py-2 text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($invoice->lines as $line)
                        <tr>
                            <td class="py-2">
                                {{ $line->description }}
                                @if ($line->meterReading)
                                    <div class="text-xs text-gray-400">
                                        Meteran: {{ $line->meterReading->previous_value }} &rarr; {{ $line->meterReading->reading_value }}
                                        ({{ $line->meterReading->usage_value }} kWh)
                                        @if ($line->meterReading->photo_path)
                                            &middot; <a href="{{ \Illuminate\Support\Facades\Storage::url($line->meterReading->photo_path) }}" target="_blank" class="text-indigo-600 hover:underline">lihat foto</a>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="py-2 text-right">{{ rupiah($line->amount) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t font-semibold">
                        <td class="py-2">Total</td>
                        <td class="py-2 text-right">{{ rupiah($invoice->total) }}</td>
                    </tr>
                    <tr class="text-gray-500">
                        <td class="py-1">Sudah dibayar</td>
                        <td class="py-1 text-right">{{ rupiah($invoice->paid_total) }}</td>
                    </tr>
                    <tr class="text-gray-800 font-semibold">
                        <td class="py-1">Sisa</td>
                        <td class="py-1 text-right">{{ rupiah($invoice->remaining()) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-6 flex items-center gap-6">
            <div>
                {!! QrCode::size(120)->generate(route('publik.tagihan', $invoice)) !!}
            </div>
            <div class="text-sm">
                <p class="text-gray-500 mb-1">Link tagihan publik (bisa dibuka penghuni tanpa login):</p>
                <a href="{{ route('publik.tagihan', $invoice) }}" target="_blank" class="text-indigo-600 hover:underline break-all">
                    {{ route('publik.tagihan', $invoice) }}
                </a>
            </div>
        </div>

        @if ($invoice->payments->isNotEmpty())
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="font-medium text-gray-800 mb-2">Riwayat Pembayaran</h3>
                <ul class="text-sm divide-y">
                    @foreach ($invoice->payments as $payment)
                        <li class="py-2 flex justify-between">
                            <span>{{ tanggal_indo($payment->paid_at) }} &middot; {{ ucfirst($payment->method) }}</span>
                            <span class="font-medium">{{ rupiah($payment->amount) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($canRecordPayment && $invoice->remaining() > 0)
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="font-medium text-gray-800 mb-4">Catat Pembayaran</h3>
                <form wire:submit="bayar" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="amount" value="Jumlah (Rp)" />
                            <x-text-input id="amount" type="number" wire:model="amount" class="mt-1 block w-full" />
                            <x-input-error :messages="$errors->get('amount')" class="mt-1" />
                        </div>
                        <div>
                            <x-input-label for="method" value="Metode" />
                            <select id="method" wire:model="method" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="cash">Tunai</option>
                                <option value="transfer">Transfer</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <x-input-label for="note" value="Catatan (opsional)" />
                        <x-text-input id="note" wire:model="note" class="mt-1 block w-full" />
                    </div>
                    <div class="flex justify-end">
                        <x-primary-button type="submit">Simpan Pembayaran</x-primary-button>
                    </div>
                </form>
            </div>
        @endif
    </div>
</div>
