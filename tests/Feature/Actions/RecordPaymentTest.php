<?php

use App\Actions\RecordPayment;
use App\Models\Invoice;

it('pembayaran sebagian menghasilkan status partial dan sisa yang benar', function () {
    $invoice = Invoice::factory()->create(['total' => 1000000, 'paid_total' => 0, 'status' => 'unpaid']);

    app(RecordPayment::class)->execute([
        'invoice_id' => $invoice->id,
        'amount' => 400000,
    ]);

    $invoice->refresh();

    expect($invoice->status)->toBe('partial')
        ->and($invoice->paid_total)->toBe(400000)
        ->and($invoice->remaining())->toBe(600000);
});

it('pembayaran penuh menghasilkan status paid', function () {
    $invoice = Invoice::factory()->create(['total' => 500000, 'paid_total' => 0, 'status' => 'unpaid']);

    app(RecordPayment::class)->execute([
        'invoice_id' => $invoice->id,
        'amount' => 500000,
    ]);

    expect($invoice->fresh()->status)->toBe('paid');
});

it('menolak jumlah pembayaran nol atau negatif', function () {
    $invoice = Invoice::factory()->create(['total' => 500000]);

    expect(fn () => app(RecordPayment::class)->execute([
        'invoice_id' => $invoice->id,
        'amount' => 0,
    ]))->toThrow(InvalidArgumentException::class);
});
