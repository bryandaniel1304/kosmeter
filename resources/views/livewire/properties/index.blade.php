<div>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Properti</h2>
            @if ($canManage)
                <x-primary-button wire:click="tambah">+ Tambah Properti</x-primary-button>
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
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Nama</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Alamat</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-500">Tarif Listrik/kWh</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-500">Tarif Air</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-500">Jumlah Kamar</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($properties as $property)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium">{{ $property->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $property->address ?? '-' }}</td>
                                <td class="px-4 py-3 text-right">{{ rupiah($property->electricity_rate) }}</td>
                                <td class="px-4 py-3 text-right">{{ rupiah($property->water_rate) }}</td>
                                <td class="px-4 py-3 text-right">{{ $property->rooms_count }}</td>
                                <td class="px-4 py-3 text-right">
                                    @if ($canManage)
                                        <button wire:click="edit({{ $property->id }})" class="text-gray-600 hover:underline text-sm">Edit</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-gray-400">Belum ada properti.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if ($showModal)
    <div class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0">
        <div class="fixed inset-0 bg-gray-500/75" wire:click="batal"></div>
        <div class="relative mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full sm:max-w-lg sm:mx-auto">
        <form wire:submit="simpan" class="p-6 space-y-4">
            <h3 class="text-lg font-medium text-gray-900">
                {{ $editingId ? 'Edit Properti' : 'Tambah Properti' }}
            </h3>

            <div>
                <x-input-label for="name" value="Nama Properti" />
                <x-text-input id="name" wire:model="name" class="mt-1 block w-full" autofocus />
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="address" value="Alamat" />
                <x-text-input id="address" wire:model="address" class="mt-1 block w-full" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-input-label for="electricity_rate" value="Tarif Listrik per kWh (Rp)" />
                    <x-text-input id="electricity_rate" type="number" step="0.01" wire:model="electricity_rate" class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->get('electricity_rate')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="water_rate" value="Tarif Air per bulan (Rp, opsional)" />
                    <x-text-input id="water_rate" type="number" step="0.01" wire:model="water_rate" class="mt-1 block w-full" />
                </div>
            </div>

            <div>
                <x-input-label for="currency_note" value="Catatan (opsional)" />
                <x-text-input id="currency_note" wire:model="currency_note" class="mt-1 block w-full" />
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
