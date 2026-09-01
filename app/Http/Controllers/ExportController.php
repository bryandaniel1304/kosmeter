<?php

namespace App\Http\Controllers;

use App\Exports\MonthlyRecapExport;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportController extends Controller
{
    public function monthlyRecap(Request $request): BinaryFileResponse
    {
        $this->authorize('viewAny', Invoice::class);

        $period = $request->query('period', now()->format('Y-m'));
        $filename = "rekap-tagihan-{$period}.xlsx";

        return Excel::download(new MonthlyRecapExport($period), $filename);
    }
}
