<?php

namespace App\Livewire\MeterReadings;

use App\Actions\RecordMeterReading;
use App\Models\MeterReading;
use App\Models\Room;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Livewire\Component;
use Livewire\WithFileUploads;

class BulkInput extends Component
{
    use WithFileUploads;

    public string $period;

    /** @var array<int, array{reading_value: ?int, photo: mixed, confirm_anomaly: bool}> */
    public array $inputs = [];

    public array $savedRoomIds = [];

    public function mount(): void
    {
        $this->period = now()->format('Y-m');
    }

    public function updatingPeriod(): void
    {
        $this->inputs = [];
    }

    public function simpanSatu(int $roomId): void
    {
        $this->authorize('create', MeterReading::class);

        $room = Room::query()->findOrFail($roomId);
        $input = $this->inputs[$roomId] ?? null;

        if (empty($input['reading_value']) && $input['reading_value'] !== 0) {
            $this->addError("inputs.{$roomId}.reading_value", 'Angka meteran wajib diisi.');

            return;
        }

        $photoPath = null;

        if (! empty($input['photo'])) {
            $photoPath = $input['photo']->store('meter-readings', 'public');
        }

        try {
            app(RecordMeterReading::class)->execute([
                'room_id' => $room->id,
                'period_label' => $this->period,
                'reading_value' => (int) $input['reading_value'],
                'photo_path' => $photoPath,
                'recorded_by' => auth()->id(),
                'confirm_anomaly' => $input['confirm_anomaly'] ?? false,
            ]);

            $this->savedRoomIds[] = $room->id;
            unset($this->inputs[$roomId]);
            session()->flash('status', "Meteran kamar {$room->code} tersimpan.");
        } catch (InvalidArgumentException $e) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            $this->addError("inputs.{$roomId}.reading_value", $e->getMessage());
        }
    }

    public function render()
    {
        $rooms = Room::query()
            ->with('property')
            ->whereIn('status', ['occupied', 'vacant'])
            ->orderBy('code')
            ->get();

        $rows = $rooms->map(function (Room $room) {
            $lastReading = MeterReading::query()
                ->where('room_id', $room->id)
                ->where('period_label', '<', $this->period)
                ->orderByDesc('period_label')
                ->first();

            $currentReading = MeterReading::query()
                ->where('room_id', $room->id)
                ->where('period_label', $this->period)
                ->first();

            $previousValue = $lastReading?->reading_value ?? $room->initial_meter_value;

            $averageUsage = MeterReading::query()
                ->where('room_id', $room->id)
                ->orderByDesc('read_at')
                ->limit(6)
                ->avg('usage_value');

            return [
                'room' => $room,
                'previous_value' => $previousValue,
                'current_reading' => $currentReading,
                'anomaly_threshold' => $averageUsage ? (float) $averageUsage * 3 : null,
                'electricity_rate' => (float) $room->property->electricity_rate,
            ];
        });

        return view('livewire.meter-readings.bulk-input', [
            'rows' => $rows,
        ]);
    }
}
