<?php

namespace App\Actions;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class RecordPayment
{
    /**
     * Catat satu pembayaran (boleh sebagian) untuk sebuah tagihan.
     * paid_total dan status invoice dihitung ulang otomatis lewat
     * PaymentObserver.
     *
     * @param  array{
     *     invoice_id: int,
     *     amount: int,
     *     paid_at?: string|null,
     *     method?: string,
     *     proof_path?: string|null,
     *     recorded_by?: int|null,
     *     note?: string|null,
     * }  $data
     */
    public function execute(array $data): Payment
    {
        $invoice = Invoice::query()->findOrFail($data['invoice_id']);
        $amount = (int) $data['amount'];

        if ($amount <= 0) {
            throw new InvalidArgumentException('Jumlah pembayaran harus lebih dari 0.');
        }

        return DB::transaction(function () use ($invoice, $amount, $data) {
            return Payment::query()->create([
                'invoice_id' => $invoice->id,
                'amount' => $amount,
                'paid_at' => $data['paid_at'] ?? now(),
                'method' => $data['method'] ?? 'cash',
                'proof_path' => $data['proof_path'] ?? null,
                'recorded_by' => $data['recorded_by'] ?? null,
                'note' => $data['note'] ?? null,
            ]);
        });
    }
}
