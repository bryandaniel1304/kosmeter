<?php

namespace App\Actions;

use App\Models\MeterReading;
use App\Models\Room;

class DetectReadingAnomaly
{
    /**
     * Berapa periode riwayat terakhir yang dipakai untuk menghitung rata-rata
     * pemakaian kamar sebagai pembanding.
     */
    private const HISTORY_LIMIT = 6;

    /**
     * Kelipatan rata-rata historis yang dianggap wajar. Selisih di atas ini
     * ditandai sebagai anomali.
     */
    private const ANOMALY_MULTIPLIER = 3;

    /**
     * Periksa apakah sebuah pembacaan meteran wajar dibanding pembacaan
     * sebelumnya dan riwayat pemakaian kamar tersebut.
     *
     * @return array{is_flagged: bool, reason: ?string}
     */
    public function execute(Room $room, int $readingValue, int $previousValue): array
    {
        if ($readingValue < $previousValue) {
            return [
                'is_flagged' => true,
                'reason' => 'Angka meteran baru lebih kecil dari angka sebelumnya.',
            ];
        }

        $usage = $readingValue - $previousValue;

        $averageUsage = MeterReading::query()
            ->where('room_id', $room->id)
            ->orderByDesc('read_at')
            ->limit(self::HISTORY_LIMIT)
            ->avg('usage_value');

        if ($averageUsage !== null && $averageUsage > 0 && $usage > $averageUsage * self::ANOMALY_MULTIPLIER) {
            $roundedAverage = round($averageUsage, 1);

            return [
                'is_flagged' => true,
                'reason' => "Pemakaian {$usage} kWh lebih dari 3x rata-rata kamar ini ({$roundedAverage} kWh).",
            ];
        }

        return [
            'is_flagged' => false,
            'reason' => null,
        ];
    }
}
