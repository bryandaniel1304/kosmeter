<?php

use App\Actions\GenerateInvoicesForPeriod;
use App\Actions\RecordMeterReading;
use App\Models\Charge;
use App\Models\Invoice;
use App\Models\Lease;
use App\Models\Property;
use App\Models\Room;
use App\Models\Tenant;

it('menampilkan halaman tagihan publik tanpa login', function () {
    $room = Room::factory()->create(['code' => 'K01']);
    $lease = Lease::factory()->create(['room_id' => $room->id]);
    $invoice = Invoice::factory()->create(['lease_id' => $lease->id]);

    $response = $this->get(route('publik.tagihan', $invoice));

    $response->assertOk();
    $response->assertSee($room->code);
});

it('hanya menampilkan data satu lease, tidak bocor ke kamar atau tagihan lain', function () {
    $roomA = Room::factory()->create(['code' => 'K01']);
    $leaseA = Lease::factory()->create(['room_id' => $roomA->id]);
    $invoiceA = Invoice::factory()->create(['lease_id' => $leaseA->id, 'period_label' => '2026-08']);

    $roomB = Room::factory()->create(['code' => 'K99']);
    $tenantB = Tenant::factory()->create(['name' => 'Rahasia Tenant B']);
    $leaseB = Lease::factory()->create(['room_id' => $roomB->id, 'tenant_id' => $tenantB->id]);
    Invoice::factory()->create(['lease_id' => $leaseB->id, 'period_label' => '2026-08']);

    $response = $this->get(route('publik.tagihan', $invoiceA));

    $response->assertOk();
    $response->assertSee($roomA->code);
    $response->assertDontSee($roomB->code);
    $response->assertDontSee('Rahasia Tenant B');
});

it('tidak bisa menebak tagihan lain lewat public_token yang salah', function () {
    $response = $this->get('/t/token-tidak-ada');

    $response->assertNotFound();
});

it('generate tagihan menghasilkan baris listrik yang tertaut ke meter_reading_id yang benar', function () {
    $property = Property::factory()->create(['electricity_rate' => 1500]);
    Charge::query()->create(['property_id' => $property->id, 'name' => 'Wifi', 'amount' => 25000, 'type' => 'per_room', 'is_active' => true]);
    $room = Room::factory()->create(['property_id' => $property->id, 'initial_meter_value' => 0]);
    $tenant = Tenant::factory()->create();
    Lease::factory()->create(['room_id' => $room->id, 'tenant_id' => $tenant->id, 'status' => 'active']);

    $reading = app(RecordMeterReading::class)->execute([
        'room_id' => $room->id,
        'period_label' => '2026-08',
        'reading_value' => 100,
    ]);

    $invoices = app(GenerateInvoicesForPeriod::class)->execute('2026-08');
    $electricityLine = $invoices->first()->lines->firstWhere('type', 'electricity');

    expect($electricityLine->meter_reading_id)->toBe($reading->id);
});
