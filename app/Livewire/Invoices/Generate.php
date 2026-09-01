<?php

namespace App\Livewire\Invoices;

use App\Actions\GenerateInvoicesForPeriod;
use App\Models\Invoice;
use App\Models\Lease;
use Livewire\Component;

class Generate extends Component
{
    public string $period;

    public bool $generated = false;

    public function mount(): void
    {
        $this->period = now()->format('Y-m');
        $this->authorize('create', Invoice::class);
    }

    public function terbitkan(): void
    {
        $this->authorize('create', Invoice::class);

        app(GenerateInvoicesForPeriod::class)->execute($this->period);

        $this->generated = true;
        session()->flash('status', 'Tagihan periode '.$this->period.' berhasil diterbitkan.');
    }

    public function render()
    {
        $activeLeases = Lease::query()->with(['room.property', 'tenant'])->where('status', 'active')->get();

        $alreadyIssued = Invoice::query()
            ->where('period_label', $this->period)
            ->pluck('lease_id');

        return view('livewire.invoices.generate', [
            'activeLeases' => $activeLeases,
            'alreadyIssuedCount' => $alreadyIssued->count(),
            'totalLeases' => $activeLeases->count(),
        ]);
    }
}
