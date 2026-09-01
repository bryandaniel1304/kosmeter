<?php

namespace App\Actions;

use App\Models\MeterReading;
use App\Models\Room;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class RecordMeterReading
{
    public function __construct(
        private readonly DetectReadingAnomaly $detectReadingAnomaly,
    ) {}

    /**
     * Simpan satu pembacaan meteran untuk sebuah kamar pada satu periode.
     *
     * previous_value selalu diambil otomatis dari pembacaan periode
     * sebelumnya (atau initial_meter_value kamar untuk pembacaan pertama).
     * usage_value selalu dihitung sistem, tidak pernah diterima dari input.
     *
     * @param  array{
     *     room_id: int,
     *     period_label: string,
     *     reading_value: int,
     *     photo_path?: string|null,
     *     read_at?: string|null,
     *     recorded_by?: int|null,
     *     confirm_anomaly?: bool,
     * }  $data
     *
     * @throws InvalidArgumentException jika sudah ada pembacaan untuk kamar+periode ini,
     *                                   atau jika pembacaan anomali belum dikonfirmasi.
     */
    public function execute(array $data): MeterReading
    {
        $room = Room::query()->findOrFail($data['room_id']);
        $periodLabel = $data['period_label'];

        $alreadyExists = MeterReading::query()
            ->where('room_id', $room->id)
            ->where('period_label', $periodLabel)
            ->exists();

        if ($alreadyExists) {
            throw new InvalidArgumentException("Kamar {$room->code} sudah punya pembacaan meteran untuk periode {$periodLabel}.");
        }

        $readingValue = (int) $data['reading_value'];
        $previousValue = $this->previousValueFor($room, $periodLabel);

        $anomaly = $this->detectReadingAnomaly->execute($room, $readingValue, $previousValue);

        if ($anomaly['is_flagged'] && empty($data['confirm_anomaly'])) {
            throw new InvalidArgumentException($anomaly['reason'].' Konfirmasi diperlukan sebelum menyimpan.');
        }

        return DB::transaction(function () use ($room, $periodLabel, $readingValue, $previousValue, $anomaly, $data) {
            return MeterReading::query()->create([
                'room_id' => $room->id,
                'period_label' => $periodLabel,
                'reading_value' => $readingValue,
                'previous_value' => $previousValue,
                'usage_value' => $readingValue - $previousValue,
                'photo_path' => $data['photo_path'] ?? null,
                'read_at' => $data['read_at'] ?? now(),
                'source' => 'manual',
                'is_flagged' => $anomaly['is_flagged'],
                'flag_reason' => $anomaly['reason'],
                'recorded_by' => $data['recorded_by'] ?? null,
            ]);
        });
    }

    /**
     * Ambil angka meteran periode sebelumnya untuk kamar ini. Jika belum
     * pernah dibaca sama sekali, pakai angka awal yang diisi saat setup kamar.
     */
    private function previousValueFor(Room $room, string $periodLabel): int
    {
        $lastReading = MeterReading::query()
            ->where('room_id', $room->id)
            ->where('period_label', '<', $periodLabel)
            ->orderByDesc('period_label')
            ->first();

        return $lastReading?->reading_value ?? $room->initial_meter_value;
    }
}
