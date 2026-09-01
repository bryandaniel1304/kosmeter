<div>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tagihan</h2>
            @can('create', \App\Models\Invoice::class)
                <a href="{{ route('invoices.generate') }}" wire:navigate>
                    <x-primary-button>+ Terbitkan Tagihan</x-primary-button>
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if (session('status'))
            <div class="bg-green-50 text-green-700 border border-green-200 rounded-md px-4 py-2 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white shadow-sm rounded-lg p-4 flex flex-wrap gap-4">
            <input type="month" wire:model.live="period" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
            <select wire:model.live="status" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua status</option>
                <option value="unpaid">Belum bayar</option>
                <option value="partial">Sebagian</option>
                <option value="paid">Lunas</option>
            </select>
        </div>

        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Periode</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Kamar</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Penghuni</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-500">Total</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-500">Sisa</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Status</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($invoices as $invoice)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">{{ $invoice->period_label }}</td>
                                <td class="px-4 py-3 font-medium">{{ $invoice->lease->room->code }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $invoice->lease->tenant->name }}</td>
                                <td class="px-4 py-3 text-right">{{ rupiah($invoice->total) }}</td>
                                <td class="px-4 py-3 text-right">{{ rupiah($invoice->remaining()) }}</td>
                                <td class="px-4 py-3">
                                    @php
                                        $badge = match ($invoice->status) {
                                            'paid' => 'bg-green-100 text-green-700',
                                            'partial' => 'bg-amber-100 text-amber-700',
                                            default => 'bg-red-100 text-red-700',
                                        };
                                        $label = match ($invoice->status) {
                                            'paid' => 'Lunas',
                                            'partial' => 'Sebagian',
                                            default => 'Belum Bayar',
                                        };
                                    @endphp
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $badge }}">{{ $label }}</span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('invoices.show', $invoice) }}" wire:navigate class="text-indigo-600 hover:underline text-sm">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-gray-400">Belum ada tagihan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t">{{ $invoices->links() }}</div>
        </div>
    </div>
</div>
