<?php

namespace App\Livewire\Invoices;

use App\Models\Invoice;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $period = '';

    public string $status = '';

    public function updatingPeriod(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $invoices = Invoice::query()
            ->with(['lease.room', 'lease.tenant'])
            ->when($this->period, fn ($q) => $q->where('period_label', $this->period))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->orderByDesc('period_label')
            ->orderBy('id')
            ->paginate(20);

        return view('livewire.invoices.index', [
            'invoices' => $invoices,
        ]);
    }
}
