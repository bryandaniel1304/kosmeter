<?php

namespace App\Livewire\Invoices;

use App\Actions\BuildWhatsappMessage;
use App\Actions\RecordPayment;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\Gate;
use InvalidArgumentException;
use Livewire\Component;

class Show extends Component
{
    public Invoice $invoice;

    public ?int $amount = null;

    public string $method = 'cash';

    public string $note = '';

    public function mount(Invoice $invoice): void
    {
        $this->invoice = $invoice;
        $this->amount = $invoice->remaining();
    }

    public function bayar(): void
    {
        $this->authorize('create', Payment::class);

        $this->validate([
            'amount' => 'required|integer|min:1',
            'method' => 'required|in:cash,transfer',
            'note' => 'nullable|string|max:255',
        ]);

        try {
            app(RecordPayment::class)->execute([
                'invoice_id' => $this->invoice->id,
                'amount' => $this->amount,
                'method' => $this->method,
                'note' => $this->note,
                'recorded_by' => auth()->id(),
            ]);

            $this->invoice->refresh();
            $this->amount = $this->invoice->remaining();
            $this->note = '';
            session()->flash('status', 'Pembayaran berhasil dicatat.');
        } catch (InvalidArgumentException $e) {
            $this->addError('amount', $e->getMessage());
        }
    }

    public function render()
    {
        $this->invoice->load(['lines.meterReading', 'payments', 'lease.room.property', 'lease.tenant']);

        return view('livewire.invoices.show', [
            'waUrl' => app(BuildWhatsappMessage::class)->toWhatsappUrl($this->invoice),
            'canRecordPayment' => Gate::allows('create', Payment::class),
        ]);
    }
}
