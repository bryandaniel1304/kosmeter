<?php

namespace App\Actions;

use App\Models\Invoice;
use App\Models\InvoiceLine;
use App\Models\Lease;
use App\Models\MeterReading;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class GenerateInvoicesForPeriod
{
    /**
     * Terbitkan tagihan untuk seluruh lease aktif pada satu periode.
     * Setiap tagihan berisi: sewa, listrik (dari pembacaan meteran periode
     * ini bila ada), air (tarif properti), dan biaya tetap/per-kamar aktif.
     *
     * Nominal akhir tiap baris dibulatkan ke rupiah terdekat (round half up)
     * karena tarif per kWh/m3 bisa desimal sedangkan uang disimpan sebagai
     * integer rupiah.
     *
     * Memanggil ulang untuk periode yang sama tidak menghasilkan duplikat:
     * lease yang sudah punya invoice pada periode itu dilewati.
     *
     * @return Collection<int, Invoice>
     */
    public function execute(string $periodLabel): Collection
    {
        return DB::transaction(function () use ($periodLabel) {
            $leases = Lease::query()
                ->with(['room.property', 'room.property.charges'])
                ->where('status', 'active')
                ->get();

            $invoices = collect();

            foreach ($leases as $lease) {
                $existing = Invoice::query()
                    ->where('lease_id', $lease->id)
                    ->where('period_label', $periodLabel)
                    ->first();

                if ($existing !== null) {
                    $invoices->push($existing);

                    continue;
                }

                $invoices->push($this->generateForLease($lease, $periodLabel));
            }

            return $invoices;
        });
    }

    private function generateForLease(Lease $lease, string $periodLabel): Invoice
    {
        $room = $lease->room;
        $property = $room->property;

        $invoice = Invoice::query()->create([
            'lease_id' => $lease->id,
            'period_label' => $periodLabel,
            'issued_at' => now(),
            'due_date' => now()->addDays(7),
            'total' => 0,
            'paid_total' => 0,
            'status' => 'unpaid',
        ]);

        $total = 0;

        // Sewa.
        $rentAmount = (int) $lease->rent_price;
        InvoiceLine::query()->create([
            'invoice_id' => $invoice->id,
            'type' => 'rent',
            'description' => 'Sewa kamar '.$room->code,
            'qty' => 1,
            'unit_price' => $rentAmount,
            'amount' => $rentAmount,
        ]);
        $total += $rentAmount;

        // Listrik, tertaut ke bukti pembacaan meteran bila tersedia.
        $meterReading = MeterReading::query()
            ->where('room_id', $room->id)
            ->where('period_label', $periodLabel)
            ->first();

        if ($meterReading !== null) {
            $electricityAmount = (int) round($meterReading->usage_value * (float) $property->electricity_rate);

            InvoiceLine::query()->create([
                'invoice_id' => $invoice->id,
                'type' => 'electricity',
                'description' => "Listrik {$meterReading->usage_value} kWh",
                'qty' => $meterReading->usage_value,
                'unit_price' => (int) round((float) $property->electricity_rate),
                'amount' => $electricityAmount,
                'meter_reading_id' => $meterReading->id,
            ]);
            $total += $electricityAmount;
        }

        // Air, tarif flat per properti.
        $waterRate = (float) $property->water_rate;
        if ($waterRate > 0) {
            $waterAmount = (int) round($waterRate);

            InvoiceLine::query()->create([
                'invoice_id' => $invoice->id,
                'type' => 'water',
                'description' => 'Air',
                'qty' => 1,
                'unit_price' => $waterAmount,
                'amount' => $waterAmount,
            ]);
            $total += $waterAmount;
        }

        // Biaya tetap/per-kamar aktif (mis. wifi, sampah). Biaya opsional
        // tidak otomatis ditagihkan.
        foreach ($property->charges as $charge) {
            if (! $charge->is_active || $charge->type === 'optional') {
                continue;
            }

            $chargeAmount = (int) $charge->amount;

            InvoiceLine::query()->create([
                'invoice_id' => $invoice->id,
                'type' => 'other',
                'description' => $charge->name,
                'qty' => 1,
                'unit_price' => $chargeAmount,
                'amount' => $chargeAmount,
            ]);
            $total += $chargeAmount;
        }

        $invoice->update(['total' => $total]);

        return $invoice->fresh('lines');
    }
}
