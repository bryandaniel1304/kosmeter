<?php

use App\Actions\GenerateInvoicesForPeriod;
use App\Actions\RecordMeterReading;
use App\Models\Charge;
use App\Models\Invoice;
use App\Models\Lease;
use App\Models\Property;
use App\Models\Room;
use App\Models\Tenant;

it('menghasilkan baris sewa, listrik, dan biaya tetap dengan total benar', function () {
    $property = Property::factory()->create(['electricity_rate' => 1500, 'water_rate' => 0]);
    Charge::factory()->create(['property_id' => $property->id, 'name' => 'Wifi', 'amount' => 25000, 'type' => 'per_room', 'is_active' => true]);

    $room = Room::factory()->create(['property_id' => $property->id, 'initial_meter_value' => 100, 'rent_price' => 800000]);
    $tenant = Tenant::factory()->create();
    $lease = Lease::factory()->create(['room_id' => $room->id, 'tenant_id' => $tenant->id, 'rent_price' => 800000, 'status' => 'active']);

    app(RecordMeterReading::class)->execute([
        'room_id' => $room->id,
        'period_label' => '2026-08',
        'reading_value' => 150, // usage 50 kWh
    ]);

    $invoices = app(GenerateInvoicesForPeriod::class)->execute('2026-08');

    $invoice = $invoices->first();

    expect($invoice->lines)->toHaveCount(3)
        ->and($invoice->total)->toBe(800000 + (50 * 1500) + 25000)
        ->and($invoice->lines->firstWhere('type', 'electricity')->meter_reading_id)->not->toBeNull();
});

it('tidak menghasilkan duplikat ketika generate dipanggil dua kali untuk periode yang sama', function () {
    $room = Room::factory()->create();
    $tenant = Tenant::factory()->create();
    Lease::factory()->create(['room_id' => $room->id, 'tenant_id' => $tenant->id, 'status' => 'active']);

    app(GenerateInvoicesForPeriod::class)->execute('2026-08');
    app(GenerateInvoicesForPeriod::class)->execute('2026-08');

    expect(Invoice::query()->where('period_label', '2026-08')->count())->toBe(1);
});
