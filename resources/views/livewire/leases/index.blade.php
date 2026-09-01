<div>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kontrak Sewa</h2>
            @if ($canManage)
                <x-primary-button wire:click="tambah">+ Kontrak Baru</x-primary-button>
            @endif
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if (session('status'))
            <div class="bg-green-50 text-green-700 border border-green-200 rounded-md px-4 py-2 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Kamar</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Penghuni</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Mulai</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Berakhir</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-500">Sewa/bulan</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Status</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($leases as $lease)
                            @php
                                $soonToEnd = $lease->status === 'active' && $lease->end_date && now()->diffInDays($lease->end_date, false) <= 30 && now()->diffInDays($lease->end_date, false) >= 0;
                            @endphp
                            <tr class="hover:bg-gray-50 {{ $soonToEnd ? 'bg-amber-50' : '' }}">
                                <td class="px-4 py-3 font-medium">{{ $lease->room->code }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $lease->tenant->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ tanggal_indo($lease->start_date) }}</td>
                                <td class="px-4 py-3 text-gray-600">
                                    {{ $lease->end_date ? tanggal_indo($lease->end_date) : '-' }}
                                    @if ($soonToEnd)
                                        <span class="ml-1 text-xs text-amber-600">(segera berakhir)</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">{{ rupiah($lease->rent_price) }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $lease->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $lease->status === 'active' ? 'Aktif' : 'Berakhir' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if ($canManage && $lease->status === 'active')
                                        <button wire:click="akhiri({{ $lease->id }})" wire:confirm="Akhiri kontrak sewa ini?" class="text-red-600 hover:underline text-sm">Akhiri</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-gray-400">Belum ada kontrak sewa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t">{{ $leases->links() }}</div>
        </div>
    </div>

    @if ($showModal)
    <div class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0">
        <div class="fixed inset-0 bg-gray-500/75" wire:click="batal"></div>
        <div class="relative mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full sm:max-w-lg sm:mx-auto">
        <form wire:submit="simpan" class="p-6 space-y-4">
            <h3 class="text-lg font-medium text-gray-900">Kontrak Sewa Baru</h3>

            <div>
                <x-input-label for="room_id" value="Kamar" />
                <select id="room_id" wire:model="room_id" wire:change="pilihKamar" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Pilih kamar</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}">{{ $room->code }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('room_id')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="tenant_id" value="Penghuni" />
                <select id="tenant_id" wire:model="tenant_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Pilih penghuni</option>
                    @foreach ($tenants as $tenant)
                        <option value="{{ $tenant->id }}">{{ $tenant->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('tenant_id')" class="mt-1" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-input-label for="start_date" value="Tanggal Mulai" />
                    <x-text-input id="start_date" type="date" wire:model="start_date" class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->get('start_date')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="end_date" value="Tanggal Berakhir (opsional)" />
                    <x-text-input id="end_date" type="date" wire:model="end_date" class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->get('end_date')" class="mt-1" />
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <x-input-label for="rent_price" value="Harga Sewa (Rp)" />
                    <x-text-input id="rent_price" type="number" wire:model="rent_price" class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->get('rent_price')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="deposit" value="Deposit (Rp)" />
                    <x-text-input id="deposit" type="number" wire:model="deposit" class="mt-1 block w-full" />
                </div>
                <div>
                    <x-input-label for="billing_day" value="Tgl. Tagih" />
                    <x-text-input id="billing_day" type="number" wire:model="billing_day" class="mt-1 block w-full" />
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <x-secondary-button type="button" wire:click="batal">Batal</x-secondary-button>
                <x-primary-button type="submit">Simpan</x-primary-button>
            </div>
        </form>
        </div>
    </div>
    @endif
</div>
