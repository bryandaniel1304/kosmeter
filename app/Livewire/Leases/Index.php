<?php

namespace App\Livewire\Leases;

use App\Actions\SaveLease;
use App\Models\Lease;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public bool $showModal = false;

    public ?int $room_id = null;

    public ?int $tenant_id = null;

    public string $start_date = '';

    public string $end_date = '';

    public ?int $rent_price = null;

    public ?int $deposit = 0;

    public int $billing_day = 1;

    protected function rules(): array
    {
        return [
            'room_id' => 'required|exists:rooms,id',
            'tenant_id' => 'required|exists:tenants,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'rent_price' => 'required|integer|min:0',
            'deposit' => 'nullable|integer|min:0',
            'billing_day' => 'required|integer|min:1|max:28',
        ];
    }

    public function tambah(): void
    {
        $this->authorize('create', Lease::class);
        $this->resetForm();
        $this->showModal = true;
    }

    public function pilihKamar(): void
    {
        if ($this->room_id) {
            $room = Room::query()->find($this->room_id);
            $this->rent_price = $room?->rent_price;
        }
    }

    public function simpan(): void
    {
        $this->authorize('create', Lease::class);
        $data = $this->validate();

        try {
            app(SaveLease::class)->execute($data);
            $this->showModal = false;
            $this->resetForm();
            session()->flash('status', 'Kontrak sewa berhasil disimpan.');
        } catch (\InvalidArgumentException $e) {
            $this->addError('room_id', $e->getMessage());
        }
    }

    public function akhiri(int $id): void
    {
        $lease = Lease::query()->findOrFail($id);
        $this->authorize('update', $lease);

        $lease->update(['status' => 'ended', 'end_date' => $lease->end_date ?? now()]);

        if ($lease->room->activeLease() === null) {
            $lease->room->update(['status' => 'vacant']);
        }

        session()->flash('status', 'Kontrak sewa diakhiri.');
    }

    public function batal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset(['room_id', 'tenant_id', 'end_date', 'rent_price', 'deposit']);
        $this->start_date = now()->toDateString();
        $this->billing_day = 1;
        $this->resetErrorBag();
    }

    public function render()
    {
        $leases = Lease::query()
            ->with(['room.property', 'tenant'])
            ->orderByDesc('status')
            ->orderBy('start_date')
            ->paginate(15);

        return view('livewire.leases.index', [
            'leases' => $leases,
            'rooms' => Room::query()->orderBy('code')->get(),
            'tenants' => Tenant::query()->orderBy('name')->get(),
            'canManage' => Gate::allows('create', Lease::class),
        ]);
    }
}
