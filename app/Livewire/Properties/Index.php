<?php

namespace App\Livewire\Properties;

use App\Models\Property;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class Index extends Component
{
    public bool $showModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $address = '';

    public ?float $electricity_rate = null;

    public ?float $water_rate = null;

    public string $currency_note = '';

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'electricity_rate' => 'required|numeric|min:0',
            'water_rate' => 'nullable|numeric|min:0',
            'currency_note' => 'nullable|string|max:255',
        ];
    }

    public function tambah(): void
    {
        $this->authorize('create', Property::class);
        $this->resetForm();
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $property = Property::query()->findOrFail($id);
        $this->authorize('update', $property);

        $this->editingId = $property->id;
        $this->name = $property->name;
        $this->address = (string) $property->address;
        $this->electricity_rate = (float) $property->electricity_rate;
        $this->water_rate = (float) $property->water_rate;
        $this->currency_note = (string) $property->currency_note;
        $this->showModal = true;
    }

    public function simpan(): void
    {
        $data = $this->validate();

        if ($this->editingId) {
            $property = Property::query()->findOrFail($this->editingId);
            $this->authorize('update', $property);
            $property->update($data);
        } else {
            $this->authorize('create', Property::class);
            Property::query()->create($data);
        }

        $this->showModal = false;
        $this->resetForm();
        session()->flash('status', 'Data properti berhasil disimpan.');
    }

    public function batal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'address', 'electricity_rate', 'water_rate', 'currency_note']);
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.properties.index', [
            'properties' => Property::query()->withCount('rooms')->orderBy('name')->get(),
            'canManage' => Gate::allows('create', Property::class),
        ]);
    }
}
