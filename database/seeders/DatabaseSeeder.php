<?php

namespace Database\Seeders;

use App\Actions\GenerateInvoicesForPeriod;
use App\Actions\RecordPayment;
use App\Models\Charge;
use App\Models\Lease;
use App\Models\MeterReading;
use App\Models\Property;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database dengan data realistis: 1 properti,
     * 20 kamar (17 terisi), 12 bulan riwayat pembacaan meteran, dan tagihan
     * campuran lunas/menunggak. Sengaja menyisipkan 1 pembacaan anomali.
     */
    public function run(): void
    {
        $owner = User::factory()->owner()->create([
            'name' => 'Bu Sari (Owner)',
            'email' => 'owner@kosmeter.test',
        ]);

        User::factory()->pengelola()->create([
            'name' => 'Pak Joko (Pengelola)',
            'email' => 'pengelola@kosmeter.test',
        ]);

        $property = Property::query()->create([
            'name' => 'Kos Melati',
            'address' => 'Jl. Melati No. 12, Yogyakarta',
            'electricity_rate' => 1444.70,
            'water_rate' => 20000,
            'currency_note' => null,
        ]);

        Charge::query()->create([
            'property_id' => $property->id, 'name' => 'Wifi', 'amount' => 25000, 'type' => 'per_room', 'is_active' => true,
        ]);
        Charge::query()->create([
            'property_id' => $property->id, 'name' => 'Sampah', 'amount' => 15000, 'type' => 'per_room', 'is_active' => true,
        ]);

        // 12 periode: 11 bulan lalu s.d. bulan berjalan. Bulan berjalan sengaja
        // dibiarkan belum ditagih supaya bisa dipakai untuk demo "Terbitkan Tagihan".
        $periods = collect(range(11, 0))
            ->map(fn (int $monthsAgo) => now()->subMonths($monthsAgo)->format('Y-m'))
            ->values();

        $rentPrices = [700000, 750000, 800000, 850000, 900000, 950000, 1000000];
        $anomalyInjected = false;

        for ($i = 1; $i <= 20; $i++) {
            $code = 'K'.str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            $occupied = $i <= 17;
            $rentPrice = $rentPrices[$i % count($rentPrices)];
            $initialMeter = random_int(0, 300);

            $room = Room::query()->create([
                'property_id' => $property->id,
                'code' => $code,
                'floor' => $i <= 10 ? '1' : '2',
                'rent_price' => $rentPrice,
                'status' => $occupied ? 'occupied' : 'vacant',
                'facilities' => ['kasur', 'lemari', 'kipas angin'],
                'note' => null,
                'initial_meter_value' => $initialMeter,
            ]);

            if (! $occupied) {
                continue;
            }

            $tenant = Tenant::factory()->create();

            $lease = Lease::query()->create([
                'room_id' => $room->id,
                'tenant_id' => $tenant->id,
                'start_date' => now()->subMonths(11)->startOfMonth(),
                'end_date' => $i === 3 ? now()->addDays(20) : null, // satu kontrak segera berakhir, untuk demo dashboard
                'rent_price' => $rentPrice,
                'deposit' => $rentPrice,
                'billing_day' => 1,
                'status' => 'active',
            ]);

            $meterValue = $initialMeter;
            $baseUsage = random_int(60, 140);

            foreach ($periods as $index => $period) {
                $isCurrentPeriod = $index === $periods->count() - 1;

                if ($isCurrentPeriod) {
                    continue; // biarkan periode berjalan belum dicatat, untuk demo input meteran.
                }

                $usage = max(10, $baseUsage + random_int(-15, 15));
                $isFlagged = false;
                $flagReason = null;

                // Sisipkan satu pembacaan anomali sebagai contoh nyata di kamar pertama.
                if (! $anomalyInjected && $i === 1 && $index === 5) {
                    $usage = $baseUsage * 5;
                    $isFlagged = true;
                    $flagReason = "Pemakaian {$usage} kWh lebih dari 3x rata-rata kamar ini.";
                    $anomalyInjected = true;
                }

                $readingValue = $meterValue + $usage;

                MeterReading::query()->create([
                    'room_id' => $room->id,
                    'period_label' => $period,
                    'reading_value' => $readingValue,
                    'previous_value' => $meterValue,
                    'usage_value' => $usage,
                    'photo_path' => null,
                    'read_at' => Carbon::createFromFormat('Y-m', $period)->endOfMonth()->subDays(2),
                    'source' => 'manual',
                    'is_flagged' => $isFlagged,
                    'flag_reason' => $flagReason,
                    'recorded_by' => $owner->id,
                ]);

                $meterValue = $readingValue;
            }
        }

        // Terbitkan tagihan untuk seluruh periode yang sudah punya pembacaan meteran,
        // lalu buat pembayaran campuran (lunas/sebagian/menunggak) supaya dashboard realistis.
        $billablePeriods = $periods->slice(0, -1)->values();

        foreach ($billablePeriods as $period) {
            $invoices = app(GenerateInvoicesForPeriod::class)->execute($period);

            foreach ($invoices as $invoice) {
                $isPastPeriod = $period !== $billablePeriods->last();
                $roll = random_int(1, 10);

                if ($isPastPeriod && $roll <= 7) {
                    // Lunas.
                    app(RecordPayment::class)->execute([
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'method' => $roll % 2 === 0 ? 'transfer' : 'cash',
                    ]);
                } elseif ($roll <= 9) {
                    // Bayar sebagian.
                    app(RecordPayment::class)->execute([
                        'invoice_id' => $invoice->id,
                        'amount' => (int) round($invoice->total * 0.5),
                        'method' => 'cash',
                    ]);
                }
                // Sisanya dibiarkan belum bayar sama sekali (menunggak).
            }
        }
    }
}
