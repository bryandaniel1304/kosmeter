<?php

use App\Actions\SaveLease;
use App\Models\Lease;
use App\Models\Room;
use App\Models\Tenant;

it('menolak dua lease aktif dengan rentang tanggal tumpang tindih di satu kamar', function () {
    $room = Room::factory()->create();
    $tenantA = Tenant::factory()->create();
    $tenantB = Tenant::factory()->create();

    app(SaveLease::class)->execute([
        'room_id' => $room->id,
        'tenant_id' => $tenantA->id,
        'start_date' => '2026-01-01',
        'end_date' => '2026-06-30',
        'rent_price' => 800000,
    ]);

    expect(fn () => app(SaveLease::class)->execute([
        'room_id' => $room->id,
        'tenant_id' => $tenantB->id,
        'start_date' => '2026-06-01',
        'end_date' => '2026-12-31',
        'rent_price' => 800000,
    ]))->toThrow(InvalidArgumentException::class);

    expect(Lease::query()->where('room_id', $room->id)->count())->toBe(1);
});

it('mengizinkan lease baru yang tanggalnya tidak tumpang tindih', function () {
    $room = Room::factory()->create();
    $tenantA = Tenant::factory()->create();
    $tenantB = Tenant::factory()->create();

    app(SaveLease::class)->execute([
        'room_id' => $room->id,
        'tenant_id' => $tenantA->id,
        'start_date' => '2026-01-01',
        'end_date' => '2026-06-30',
        'rent_price' => 800000,
        'status' => 'ended',
    ]);

    $lease = app(SaveLease::class)->execute([
        'room_id' => $room->id,
        'tenant_id' => $tenantB->id,
        'start_date' => '2026-07-01',
        'rent_price' => 850000,
    ]);

    expect($lease)->not->toBeNull()
        ->and(Lease::query()->where('room_id', $room->id)->count())->toBe(2);
});

it('mengubah status kamar menjadi occupied ketika lease aktif dibuat', function () {
    $room = Room::factory()->create(['status' => 'vacant']);
    $tenant = Tenant::factory()->create();

    app(SaveLease::class)->execute([
        'room_id' => $room->id,
        'tenant_id' => $tenant->id,
        'start_date' => '2026-01-01',
        'rent_price' => 800000,
    ]);

    expect($room->fresh()->status)->toBe('occupied');
});
