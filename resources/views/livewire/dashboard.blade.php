<div>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="KOSMETER" class="h-9 w-9">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white shadow-sm rounded-lg p-4">
                <p class="text-sm text-gray-500">Kamar Terisi</p>
                <p class="text-2xl font-semibold text-gray-800">{{ $occupiedRooms }} / {{ $totalRooms }}</p>
            </div>
            <div class="bg-white shadow-sm rounded-lg p-4">
                <p class="text-sm text-gray-500">Kamar Kosong</p>
                <p class="text-2xl font-semibold text-gray-800">{{ $vacantRooms }}</p>
            </div>
            <div class="bg-white shadow-sm rounded-lg p-4">
                <p class="text-sm text-gray-500">Tagihan Belum Lunas</p>
                <p class="text-2xl font-semibold text-gray-800">{{ $jumlahTagihanMenunggak }}</p>
            </div>
            <div class="bg-white shadow-sm rounded-lg p-4">
                <p class="text-sm text-gray-500">Total Tunggakan</p>
                <p class="text-2xl font-semibold text-red-600">{{ rupiah($totalTunggakan) }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="font-medium text-gray-800 mb-4">Tagihan Belum Lunas Terbesar</h3>
                <ul class="divide-y text-sm">
                    @forelse ($penunggak as $item)
                        <li class="py-2 flex justify-between">
                            <div>
                                <a href="{{ route('invoices.show', $item->invoice) }}" wire:navigate class="font-medium text-indigo-600 hover:underline">
                                    {{ $item->invoice->lease->room->code }} — {{ $item->invoice->lease->tenant->name }}
                                </a>
                                <p class="text-gray-400 text-xs">{{ $item->invoice->period_label }}</p>
                            </div>
                            <span class="font-medium">{{ rupiah($item->sisa) }}</span>
                        </li>
                    @empty
                        <li class="py-6 text-center text-gray-400">Tidak ada tunggakan. 🎉</li>
                    @endforelse
                </ul>
            </div>

            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="font-medium text-gray-800 mb-4">Kontrak Berakhir dalam 30 Hari</h3>
                <ul class="divide-y text-sm">
                    @forelse ($leasesEndingSoon as $lease)
                        <li class="py-2 flex justify-between">
                            <div>
                                <span class="font-medium">{{ $lease->room->code }}</span>
                                <span class="text-gray-500">— {{ $lease->tenant->name }}</span>
                            </div>
                            <span class="text-amber-600">{{ tanggal_indo($lease->end_date) }}</span>
                        </li>
                    @empty
                        <li class="py-6 text-center text-gray-400">Tidak ada kontrak yang segera berakhir.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-6">
            <h3 class="font-medium text-gray-800 mb-4">Konsumsi Listrik per Kamar (rata-rata 6 bulan terakhir)</h3>
            <div class="space-y-2">
                @forelse ($consumptionByRoom as $item)
                    @php
                        $maxUsage = $consumptionByRoom->max('average_usage') ?: 1;
                        $widthPercent = $maxUsage > 0 ? min(100, ($item->average_usage / $maxUsage) * 100) : 0;
                    @endphp
                    <div class="flex items-center gap-3 text-sm">
                        <span class="w-16 shrink-0 font-medium">{{ $item->room->code }}</span>
                        <div class="flex-1 bg-gray-100 rounded-full h-3">
                            <div class="bg-indigo-500 h-3 rounded-full" style="width: {{ $widthPercent }}%"></div>
                        </div>
                        <span class="w-24 text-right text-gray-500 shrink-0">{{ $item->average_usage }} kWh</span>
                    </div>
                @empty
                    <p class="text-gray-400 text-sm">Belum ada data pembacaan meteran.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
