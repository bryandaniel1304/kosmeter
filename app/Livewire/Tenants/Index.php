<?php

namespace App\Livewire\Tenants;

use App\Models\Tenant;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $phone = '';

    public string $id_card_number = '';

    public string $emergency_contact = '';

    public string $note = '';

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'id_card_number' => 'nullable|string|max:30',
            'emergency_contact' => 'nullable|string|max:30',
            'note' => 'nullable|string|max:255',
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function tambah(): void
    {
        $this->authorize('create', Tenant::class);
        $this->resetForm();
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $tenant = Tenant::query()->findOrFail($id);
        $this->authorize('update', $tenant);

        $this->editingId = $tenant->id;
        $this->name = $tenant->name;
        $this->phone = (string) $tenant->phone;
        $this->id_card_number = (string) $tenant->id_card_number;
        $this->emergency_contact = (string) $tenant->emergency_contact;
        $this->note = (string) $tenant->note;
        $this->showModal = true;
    }

    public function simpan(): void
    {
        $data = $this->validate();

        if ($this->editingId) {
            $tenant = Tenant::query()->findOrFail($this->editingId);
            $this->authorize('update', $tenant);
            $tenant->update($data);
        } else {
            $this->authorize('create', Tenant::class);
            Tenant::query()->create($data);
        }

        $this->showModal = false;
        $this->resetForm();
        session()->flash('status', 'Data penghuni berhasil disimpan.');
    }

    public function hapus(int $id): void
    {
        $tenant = Tenant::query()->findOrFail($id);
        $this->authorize('delete', $tenant);
        $tenant->delete();
        session()->flash('status', 'Penghuni dihapus.');
    }

    public function batal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'phone', 'id_card_number', 'emergency_contact', 'note']);
        $this->resetErrorBag();
    }

    public function render()
    {
        $tenants = Tenant::query()
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.tenants.index', [
            'tenants' => $tenants,
            'canManage' => Gate::allows('create', Tenant::class),
        ]);
    }
}
