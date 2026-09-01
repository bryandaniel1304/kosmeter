<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Input Meteran Massal</h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if (session('status'))
            <div class="bg-green-50 text-green-700 border border-green-200 rounded-md px-4 py-2 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white shadow-sm rounded-lg p-4 flex items-center gap-4">
            <x-input-label for="period" value="Periode" class="whitespace-nowrap" />
            <input id="period" type="month" wire:model.live="period"
                class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
        </div>

        <div class="space-y-3">
            @foreach ($rows as $row)
                @php
                    $room = $row['room'];
                    $previous = $row['previous_value'];
                    $rate = $row['electricity_rate'];
                    $threshold = $row['anomaly_threshold'];
                    $existing = $row['current_reading'];
                @endphp

                <div class="bg-white shadow-sm rounded-lg p-4"
                     x-data="{
                        reading: null,
                        previous: {{ $previous }},
                        rate: {{ $rate }},
                        threshold: {{ $threshold ?? 'null' }},
                        get diff() { return this.reading === null || this.reading === '' ? null : Number(this.reading) - this.previous },
                        get estimasi() { return this.diff === null ? null : Math.round(this.diff * this.rate) },
                        get isAnomali() { return this.diff !== null && (this.diff < 0 || (this.threshold && this.diff > this.threshold)) },
                     }">
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <span class="font-semibold text-gray-800">{{ $room->code }}</span>
                            <span class="text-xs text-gray-400 ml-2">{{ $room->property->name }}</span>
                        </div>
                        @if ($existing)
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                Tersimpan: {{ $existing->reading_value }} ({{ $existing->usage_value }} kWh)
                            </span>
                        @endif
                    </div>

                    @if (! $existing)
                        <div class="grid grid-cols-2 gap-3 items-end">
                            <div>
                                <label class="text-xs text-gray-500">Bulan lalu</label>
                                <div class="text-lg font-semibold text-gray-400">{{ $previous }}</div>
                            </div>
                            <div>
                                <label class="text-xs text-gray-500">Angka sekarang</label>
                                <input type="number" inputmode="numeric" pattern="[0-9]*"
                                    x-model="reading"
                                    wire:model="inputs.{{ $room->id }}.reading_value"
                                    :class="isAnomali ? 'border-red-400 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500'"
                                    class="text-lg font-semibold w-full rounded-md shadow-sm" />
                                <x-input-error :messages="$errors->get('inputs.'.$room->id.'.reading_value')" class="mt-1" />
                            </div>
                        </div>

                        <div class="mt-2 flex items-center justify-between text-sm">
                            <div>
                                <span class="text-gray-500">Selisih:</span>
                                <span class="font-medium" x-text="diff === null ? '-' : diff + ' kWh'"></span>
                                <span class="text-gray-500 ml-3">Estimasi:</span>
                                <span class="font-medium" x-text="estimasi === null ? '-' : 'Rp' + estimasi.toLocaleString('id-ID')"></span>
                            </div>
                        </div>

                        <div x-show="isAnomali" x-cloak class="mt-2 bg-red-50 border border-red-200 rounded-md p-2 text-sm text-red-700">
                            <p class="mb-1">⚠ Angka ini tampak tidak wajar dibanding riwayat kamar ini.</p>
                            <label class="flex items-center gap-2">
                                <input type="checkbox" wire:model="inputs.{{ $room->id }}.confirm_anomaly" class="rounded border-gray-300 text-red-600">
                                <span>Saya sudah cek ulang, angka ini benar.</span>
                            </label>
                        </div>

                        <div class="mt-3 flex items-center gap-3">
                            <label class="text-sm text-gray-600 flex items-center gap-2 cursor-pointer">
                                <input type="file" accept="image/*" capture="environment"
                                    wire:model="inputs.{{ $room->id }}.photo" class="hidden" id="photo-{{ $room->id }}">
                                <span onclick="document.getElementById('photo-{{ $room->id }}').click()"
                                    class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-sm text-gray-600 hover:bg-gray-50">
                                    📷 Foto Meteran
                                </span>
                            </label>
                            @if (! empty($inputs[$room->id]['photo'] ?? null))
                                <span class="text-xs text-green-600">Foto terpilih</span>
                            @endif

                            <x-primary-button wire:click="simpanSatu({{ $room->id }})" class="ml-auto">
                                Simpan
                            </x-primary-button>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
