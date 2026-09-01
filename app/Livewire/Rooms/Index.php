<?php

namespace App\Livewire\Rooms;

use App\Models\Property;
use App\Models\Room;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showModal = false;

    public ?int $editingId = null;

    public ?int $property_id = null;

    public string $code = '';

    public string $floor = '';

    public ?int $rent_price = null;

    public string $status = 'vacant';

    public ?int $initial_meter_value = 0;

    public string $note = '';

    protected function rules(): array
    {
        return [
            'property_id' => 'required|exists:properties,id',
            'code' => 'required|string|max:50',
            'floor' => 'nullable|string|max:50',
            'rent_price' => 'required|integer|min:0',
            'status' => 'required|in:vacant,occupied,maintenance',
            'initial_meter_value' => 'required|integer|min:0',
            'note' => 'nullable|string|max:255',
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function tambah(): void
    {
        $this->authorize('create', Room::class);
        $this->resetForm();
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $room = Room::query()->findOrFail($id);
        $this->authorize('update', $room);

        $this->editingId = $room->id;
        $this->property_id = $room->property_id;
        $this->code = $room->code;
        $this->floor = (string) $room->floor;
        $this->rent_price = $room->rent_price;
        $this->status = $room->status;
        $this->initial_meter_value = $room->initial_meter_value;
        $this->note = (string) $room->note;
        $this->showModal = true;
    }

    public function simpan(): void
    {
        $data = $this->validate();

        if ($this->editingId) {
            $room = Room::query()->findOrFail($this->editingId);
            $this->authorize('update', $room);
            $room->update($data);
        } else {
            $this->authorize('create', Room::class);
            Room::query()->create($data);
        }

        $this->showModal = false;
        $this->resetForm();
        session()->flash('status', 'Data kamar berhasil disimpan.');
    }

    public function hapus(int $id): void
    {
        $room = Room::query()->findOrFail($id);
        $this->authorize('delete', $room);
        $room->delete();
        session()->flash('status', 'Kamar dihapus.');
    }

    public function batal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'property_id', 'code', 'floor', 'rent_price', 'note']);
        $this->status = 'vacant';
        $this->initial_meter_value = 0;
        $this->resetErrorBag();
    }

    public function render()
    {
        $rooms = Room::query()
            ->with('property')
            ->when($this->search, fn ($q) => $q->where('code', 'like', "%{$this->search}%"))
            ->orderBy('code')
            ->paginate(15);

        return view('livewire.rooms.index', [
            'rooms' => $rooms,
            'properties' => Property::query()->orderBy('name')->get(),
            'canManage' => Gate::allows('create', Room::class),
        ]);
    }
}
