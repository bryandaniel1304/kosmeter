<div>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kamar</h2>
            @if ($canManage)
                <x-primary-button wire:click="tambah">+ Tambah Kamar</x-primary-button>
            @endif
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if (session('status'))
            <div class="bg-green-50 text-green-700 border border-green-200 rounded-md px-4 py-2 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white shadow-sm rounded-lg p-4">
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Cari kode kamar..."
                class="w-full max-w-md rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
        </div>

        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Kode</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Properti</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Lantai</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-500">Harga Sewa</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Status</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($rooms as $room)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium">{{ $room->code }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $room->property->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $room->floor ?? '-' }}</td>
                                <td class="px-4 py-3 text-right">{{ rupiah($room->rent_price) }}</td>
                                <td class="px-4 py-3">
                                    @php
                                        $badge = match ($room->status) {
                                            'occupied' => 'bg-green-100 text-green-700',
                                            'maintenance' => 'bg-amber-100 text-amber-700',
                                            default => 'bg-gray-100 text-gray-600',
                                        };
                                        $label = match ($room->status) {
                                            'occupied' => 'Terisi',
                                            'maintenance' => 'Perbaikan',
                                            default => 'Kosong',
                                        };
                                    @endphp
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $badge }}">{{ $label }}</span>
                                </td>
                                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                    @if ($canManage)
                                        <button wire:click="edit({{ $room->id }})" class="text-gray-600 hover:underline text-sm">Edit</button>
                                        <button wire:click="hapus({{ $room->id }})" wire:confirm="Yakin hapus kamar ini?" class="text-red-600 hover:underline text-sm">Hapus</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-gray-400">Belum ada kamar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t">{{ $rooms->links() }}</div>
        </div>
    </div>

    @if ($showModal)
    <div class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0">
        <div class="fixed inset-0 bg-gray-500/75" wire:click="batal"></div>
        <div class="relative mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full sm:max-w-lg sm:mx-auto">
        <form wire:submit="simpan" class="p-6 space-y-4">
            <h3 class="text-lg font-medium text-gray-900">
                {{ $editingId ? 'Edit Kamar' : 'Tambah Kamar' }}
            </h3>

            <div>
                <x-input-label for="property_id" value="Properti" />
                <select id="property_id" wire:model="property_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Pilih properti</option>
                    @foreach ($properties as $property)
                        <option value="{{ $property->id }}">{{ $property->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('property_id')" class="mt-1" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-input-label for="code" value="Kode Kamar" />
                    <x-text-input id="code" wire:model="code" class="mt-1 block w-full" placeholder="K01" />
                    <x-input-error :messages="$errors->get('code')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="floor" value="Lantai" />
                    <x-text-input id="floor" wire:model="floor" class="mt-1 block w-full" />
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-input-label for="rent_price" value="Harga Sewa/bulan (Rp)" />
                    <x-text-input id="rent_price" type="number" wire:model="rent_price" class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->get('rent_price')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="status" value="Status" />
                    <select id="status" wire:model="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="vacant">Kosong</option>
                        <option value="occupied">Terisi</option>
                        <option value="maintenance">Perbaikan</option>
                    </select>
                </div>
            </div>

            <div>
                <x-input-label for="initial_meter_value" value="Angka Meteran Awal" />
                <x-text-input id="initial_meter_value" type="number" wire:model="initial_meter_value" class="mt-1 block w-full" />
                <p class="text-xs text-gray-400 mt-1">Dipakai sebagai angka pembanding untuk pembacaan meteran pertama kamar ini.</p>
            </div>

            <div>
                <x-input-label for="note" value="Catatan (opsional)" />
                <x-text-input id="note" wire:model="note" class="mt-1 block w-full" />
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
