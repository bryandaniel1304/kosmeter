<div>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Biaya Tambahan</h2>
            @if ($canManage)
                <x-primary-button wire:click="tambah">+ Tambah Biaya</x-primary-button>
            @endif
        </div>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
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
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Properti</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-500">Jumlah</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Tipe</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Status</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($charges as $charge)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium">{{ $charge->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $charge->property->name }}</td>
                                <td class="px-4 py-3 text-right">{{ rupiah($charge->amount) }}</td>
                                <td class="px-4 py-3 text-gray-600">
                                    {{ match($charge->type) { 'fixed' => 'Tetap', 'per_room' => 'Per Kamar', default => 'Opsional' } }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $charge->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                        {{ $charge->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                    @if ($canManage)
                                        <button wire:click="edit({{ $charge->id }})" class="text-gray-600 hover:underline text-sm">Edit</button>
                                        <button wire:click="hapus({{ $charge->id }})" wire:confirm="Yakin hapus biaya ini?" class="text-red-600 hover:underline text-sm">Hapus</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-gray-400">Belum ada biaya tambahan.</td>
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
                {{ $editingId ? 'Edit Biaya' : 'Tambah Biaya' }}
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

            <div>
                <x-input-label for="name" value="Nama Biaya" />
                <x-text-input id="name" wire:model="name" class="mt-1 block w-full" placeholder="Wifi, Sampah, dll" />
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-input-label for="amount" value="Jumlah (Rp)" />
                    <x-text-input id="amount" type="number" wire:model="amount" class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->get('amount')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="type" value="Tipe" />
                    <select id="type" wire:model="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="fixed">Tetap</option>
                        <option value="per_room">Per Kamar</option>
                        <option value="optional">Opsional (tidak otomatis ditagih)</option>
                    </select>
                </div>
            </div>

            <label class="flex items-center gap-2">
                <input type="checkbox" wire:model="is_active" class="rounded border-gray-300 text-indigo-600">
                <span class="text-sm text-gray-700">Aktif</span>
            </label>

            <div class="flex justify-end gap-2 pt-2">
                <x-secondary-button type="button" wire:click="batal">Batal</x-secondary-button>
                <x-primary-button type="submit">Simpan</x-primary-button>
            </div>
        </form>
        </div>
    </div>
    @endif
</div>
