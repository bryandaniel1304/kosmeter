<?php

use App\Actions\RecordMeterReading;
use App\Models\MeterReading;
use App\Models\Room;

it('menghitung usage_value dari selisih dua pembacaan berurutan', function () {
    $room = Room::factory()->create(['initial_meter_value' => 100]);

    $reading = app(RecordMeterReading::class)->execute([
        'room_id' => $room->id,
        'period_label' => '2026-08',
        'reading_value' => 150,
    ]);

    expect($reading->previous_value)->toBe(100)
        ->and($reading->usage_value)->toBe(50)
        ->and($reading->is_flagged)->toBeFalse();

    $next = app(RecordMeterReading::class)->execute([
        'room_id' => $room->id,
        'period_label' => '2026-09',
        'reading_value' => 210,
    ]);

    expect($next->previous_value)->toBe(150)
        ->and($next->usage_value)->toBe(60);
});

it('menandai anomali ketika pembacaan lebih kecil dari sebelumnya, bukan langsung menyimpan', function () {
    $room = Room::factory()->create(['initial_meter_value' => 200]);

    expect(fn () => app(RecordMeterReading::class)->execute([
        'room_id' => $room->id,
        'period_label' => '2026-08',
        'reading_value' => 150,
    ]))->toThrow(InvalidArgumentException::class);

    expect(MeterReading::query()->count())->toBe(0);
});

it('mengizinkan penyimpanan pembacaan anomali setelah dikonfirmasi', function () {
    $room = Room::factory()->create(['initial_meter_value' => 200]);

    $reading = app(RecordMeterReading::class)->execute([
        'room_id' => $room->id,
        'period_label' => '2026-08',
        'reading_value' => 150,
        'confirm_anomaly' => true,
    ]);

    expect($reading->is_flagged)->toBeTrue();
});

it('menandai anomali ketika selisih lebih dari 3x rata-rata historis kamar', function () {
    $room = Room::factory()->create(['initial_meter_value' => 0]);

    // Riwayat 3 bulan dengan pemakaian rata-rata 50 kWh.
    MeterReading::factory()->create([
        'room_id' => $room->id, 'period_label' => '2026-05',
        'previous_value' => 0, 'reading_value' => 50, 'usage_value' => 50,
        'read_at' => now()->subMonths(3),
    ]);
    MeterReading::factory()->create([
        'room_id' => $room->id, 'period_label' => '2026-06',
        'previous_value' => 50, 'reading_value' => 100, 'usage_value' => 50,
        'read_at' => now()->subMonths(2),
    ]);
    MeterReading::factory()->create([
        'room_id' => $room->id, 'period_label' => '2026-07',
        'previous_value' => 100, 'reading_value' => 150, 'usage_value' => 50,
        'read_at' => now()->subMonth(),
    ]);

    // Pemakaian bulan ini 300 kWh, jauh di atas 3x rata-rata (150).
    expect(fn () => app(RecordMeterReading::class)->execute([
        'room_id' => $room->id,
        'period_label' => '2026-08',
        'reading_value' => 450,
    ]))->toThrow(InvalidArgumentException::class);
});

it('menolak pembacaan kedua untuk kamar dan periode yang sama', function () {
    $room = Room::factory()->create(['initial_meter_value' => 0]);

    app(RecordMeterReading::class)->execute([
        'room_id' => $room->id,
        'period_label' => '2026-08',
        'reading_value' => 50,
    ]);

    expect(fn () => app(RecordMeterReading::class)->execute([
        'room_id' => $room->id,
        'period_label' => '2026-08',
        'reading_value' => 80,
    ]))->toThrow(InvalidArgumentException::class);

    expect(MeterReading::query()->where('room_id', $room->id)->count())->toBe(1);
});
