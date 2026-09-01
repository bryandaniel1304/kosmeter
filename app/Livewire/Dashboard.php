<?php

namespace App\Livewire;

use App\Models\Invoice;
use App\Models\Lease;
use App\Models\Room;
use Illuminate\Support\Carbon;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $totalRooms = Room::query()->count();
        $occupiedRooms = Room::query()->where('status', 'occupied')->count();
        $vacantRooms = Room::query()->where('status', 'vacant')->count();

        $unpaidInvoices = Invoice::query()
            ->whereIn('status', ['unpaid', 'partial'])
            ->with(['lease.room', 'lease.tenant'])
            ->get();

        $totalTunggakan = (int) $unpaidInvoices->sum(fn (Invoice $i) => $i->total - $i->paid_total);

        $penunggak = $unpaidInvoices
            ->map(fn (Invoice $i) => (object) [
                'invoice' => $i,
                'sisa' => $i->remaining(),
            ])
            ->sortByDesc('sisa')
            ->take(10)
            ->values();

        $leasesEndingSoon = Lease::query()
            ->with(['room', 'tenant'])
            ->where('status', 'active')
            ->whereNotNull('end_date')
            ->whereBetween('end_date', [now(), now()->addDays(30)])
            ->orderBy('end_date')
            ->get();

        // Konsumsi listrik 6 bulan terakhir per kamar, untuk grafik ringkas.
        $consumptionByRoom = Room::query()
            ->with(['meterReadings' => fn ($q) => $q->orderByDesc('period_label')->limit(6)])
            ->where('status', 'occupied')
            ->get()
            ->map(fn (Room $room) => (object) [
                'room' => $room,
                'average_usage' => round($room->meterReadings->avg('usage_value') ?? 0, 1),
                'latest_usage' => $room->meterReadings->first()?->usage_value,
            ]);

        return view('livewire.dashboard', [
            'totalRooms' => $totalRooms,
            'occupiedRooms' => $occupiedRooms,
            'vacantRooms' => $vacantRooms,
            'totalTunggakan' => $totalTunggakan,
            'jumlahTagihanMenunggak' => $unpaidInvoices->count(),
            'penunggak' => $penunggak,
            'leasesEndingSoon' => $leasesEndingSoon,
            'consumptionByRoom' => $consumptionByRoom,
        ]);
    }
}
