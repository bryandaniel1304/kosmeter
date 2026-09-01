<?php

namespace App\Observers;

use App\Actions\RecalculateInvoiceStatus;
use App\Models\Payment;

class PaymentObserver
{
    public function created(Payment $payment): void
    {
        $this->recalculate($payment);
    }

    public function updated(Payment $payment): void
    {
        $this->recalculate($payment);
    }

    public function deleted(Payment $payment): void
    {
        $this->recalculate($payment);
    }

    private function recalculate(Payment $payment): void
    {
        $invoice = $payment->invoice()->first();

        if ($invoice !== null) {
            app(RecalculateInvoiceStatus::class)->execute($invoice);
        }
    }
}
