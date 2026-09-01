<div>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Penghuni</h2>
            <x-primary-button wire:click="tambah">+ Tambah Penghuni</x-primary-button>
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
                placeholder="Cari nama penghuni..."
                class="w-full max-w-md rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
        </div>

        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Nama</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Telepon</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">No. KTP</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Kontak Darurat</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($tenants as $tenant)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium">{{ $tenant->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $tenant->phone ?? '-' }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $tenant->id_card_number ?? '-' }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $tenant->emergency_contact ?? '-' }}</td>
                                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                    <button wire:click="edit({{ $tenant->id }})" class="text-gray-600 hover:underline text-sm">Edit</button>
                                    @if ($canManage)
                                        <button wire:click="hapus({{ $tenant->id }})" wire:confirm="Yakin hapus penghuni ini?" class="text-red-600 hover:underline text-sm">Hapus</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-gray-400">Belum ada penghuni.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t">{{ $tenants->links() }}</div>
        </div>
    </div>

    @if ($showModal)
    <div class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0">
        <div class="fixed inset-0 bg-gray-500/75" wire:click="batal"></div>
        <div class="relative mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full sm:max-w-lg sm:mx-auto">
        <form wire:submit="simpan" class="p-6 space-y-4">
            <h3 class="text-lg font-medium text-gray-900">
                {{ $editingId ? 'Edit Penghuni' : 'Tambah Penghuni' }}
            </h3>

            <div>
                <x-input-label for="name" value="Nama" />
                <x-text-input id="name" wire:model="name" class="mt-1 block w-full" autofocus />
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-input-label for="phone" value="Telepon" />
                    <x-text-input id="phone" wire:model="phone" class="mt-1 block w-full" placeholder="08xxxxxxxxxx" />
                </div>
                <div>
                    <x-input-label for="id_card_number" value="No. KTP (opsional)" />
                    <x-text-input id="id_card_number" wire:model="id_card_number" class="mt-1 block w-full" />
                </div>
            </div>

            <div>
                <x-input-label for="emergency_contact" value="Kontak Darurat (opsional)" />
                <x-text-input id="emergency_contact" wire:model="emergency_contact" class="mt-1 block w-full" />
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
