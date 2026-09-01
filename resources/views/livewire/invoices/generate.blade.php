<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Terbitkan Tagihan</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if (session('status'))
            <div class="bg-green-50 text-green-700 border border-green-200 rounded-md px-4 py-2 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white shadow-sm rounded-lg p-6 space-y-4">
            <div>
                <x-input-label for="period" value="Periode Tagihan" />
                <input id="period" type="month" wire:model.live="period"
                    class="mt-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
            </div>

            <p class="text-sm text-gray-600">
                Ada <strong>{{ $totalLeases }}</strong> kontrak sewa aktif.
                @if ($alreadyIssuedCount > 0)
                    <strong>{{ $alreadyIssuedCount }}</strong> di antaranya sudah punya tagihan untuk periode {{ $period }}
                    dan akan dilewati.
                @endif
            </p>

            <div class="border rounded-md divide-y">
                @foreach ($activeLeases as $lease)
                    <div class="px-4 py-2 text-sm flex justify-between">
                        <span>{{ $lease->room->code }} — {{ $lease->tenant->name }}</span>
                        <span class="text-gray-500">{{ rupiah($lease->rent_price) }}/bulan</span>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-end">
                <x-primary-button wire:click="terbitkan" wire:confirm="Terbitkan tagihan untuk semua kontrak aktif periode {{ $period }}?">
                    Terbitkan Tagihan
                </x-primary-button>
            </div>

            @if ($generated)
                <div class="text-center pt-2">
                    <a href="{{ route('invoices.index') }}" wire:navigate class="text-indigo-600 hover:underline text-sm">
                        Lihat daftar tagihan &rarr;
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
