<?php

namespace App\Actions;

use App\Models\Lease;
use App\Models\Room;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class SaveLease
{
    /**
     * Buat lease baru untuk sebuah kamar, memastikan tidak ada lease aktif
     * lain yang tanggalnya tumpang tindih di kamar yang sama.
     *
     * @param  array{
     *     room_id: int,
     *     tenant_id: int,
     *     start_date: string,
     *     end_date?: string|null,
     *     rent_price: int,
     *     deposit?: int,
     *     billing_day?: int,
     *     status?: string,
     * }  $data
     *
     * @throws InvalidArgumentException jika tumpang tindih dengan lease aktif lain di kamar itu.
     */
    public function execute(array $data): Lease
    {
        $room = Room::query()->findOrFail($data['room_id']);

        $this->assertNoOverlap($room->id, $data['start_date'], $data['end_date'] ?? null);

        return DB::transaction(function () use ($room, $data) {
            $lease = Lease::query()->create([
                'room_id' => $room->id,
                'tenant_id' => $data['tenant_id'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'] ?? null,
                'rent_price' => (int) $data['rent_price'],
                'deposit' => (int) ($data['deposit'] ?? 0),
                'billing_day' => (int) ($data['billing_day'] ?? 1),
                'status' => $data['status'] ?? 'active',
            ]);

            if ($lease->status === 'active') {
                $room->update(['status' => 'occupied']);
            }

            return $lease;
        });
    }

    /**
     * Pastikan tidak ada lease lain (selain $ignoreLeaseId) di kamar yang sama
     * dengan rentang tanggal yang tumpang tindih. Lease tanpa end_date
     * dianggap berjalan tanpa batas waktu.
     */
    private function assertNoOverlap(int $roomId, string $startDate, ?string $endDate, ?int $ignoreLeaseId = null): void
    {
        $query = Lease::query()
            ->where('room_id', $roomId)
            ->where('status', 'active')
            ->when($ignoreLeaseId, fn ($q) => $q->where('id', '!=', $ignoreLeaseId))
            ->where(function ($q) use ($startDate, $endDate) {
                $q->where('start_date', '<=', $endDate ?? '9999-12-31')
                    ->where(function ($q2) use ($startDate) {
                        $q2->whereNull('end_date')
                            ->orWhere('end_date', '>=', $startDate);
                    });
            });

        if ($query->exists()) {
            throw new InvalidArgumentException('Kamar ini sudah punya lease aktif lain yang tanggalnya tumpang tindih.');
        }
    }
}
