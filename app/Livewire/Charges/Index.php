<?php

namespace App\Livewire\Charges;

use App\Models\Charge;
use App\Models\Property;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class Index extends Component
{
    public bool $showModal = false;

    public ?int $editingId = null;

    public ?int $property_id = null;

    public string $name = '';

    public ?int $amount = null;

    public string $type = 'per_room';

    public bool $is_active = true;

    protected function rules(): array
    {
        return [
            'property_id' => 'required|exists:properties,id',
            'name' => 'required|string|max:255',
            'amount' => 'required|integer|min:0',
            'type' => 'required|in:fixed,per_room,optional',
            'is_active' => 'boolean',
        ];
    }

    public function tambah(): void
    {
        $this->authorize('create', Charge::class);
        $this->resetForm();
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $charge = Charge::query()->findOrFail($id);
        $this->authorize('update', $charge);

        $this->editingId = $charge->id;
        $this->property_id = $charge->property_id;
        $this->name = $charge->name;
        $this->amount = $charge->amount;
        $this->type = $charge->type;
        $this->is_active = $charge->is_active;
        $this->showModal = true;
    }

    public function simpan(): void
    {
        $data = $this->validate();

        if ($this->editingId) {
            $charge = Charge::query()->findOrFail($this->editingId);
            $this->authorize('update', $charge);
            $charge->update($data);
        } else {
            $this->authorize('create', Charge::class);
            Charge::query()->create($data);
        }

        $this->showModal = false;
        $this->resetForm();
        session()->flash('status', 'Biaya tambahan berhasil disimpan.');
    }

    public function hapus(int $id): void
    {
        $charge = Charge::query()->findOrFail($id);
        $this->authorize('delete', $charge);
        $charge->delete();
        session()->flash('status', 'Biaya tambahan dihapus.');
    }

    public function batal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'property_id', 'name', 'amount']);
        $this->type = 'per_room';
        $this->is_active = true;
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.charges.index', [
            'charges' => Charge::query()->with('property')->orderBy('name')->get(),
            'properties' => Property::query()->orderBy('name')->get(),
            'canManage' => Gate::allows('create', Charge::class),
        ]);
    }
}
