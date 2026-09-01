<?php

use App\Http\Controllers\ExportController;
use App\Http\Controllers\InvoicePdfController;
use App\Http\Controllers\PublicInvoiceController;
use App\Livewire\Charges\Index as ChargesIndex;
use App\Livewire\Dashboard;
use App\Livewire\Invoices\Generate as InvoicesGenerate;
use App\Livewire\Invoices\Index as InvoicesIndex;
use App\Livewire\Invoices\Show as InvoicesShow;
use App\Livewire\Leases\Index as LeasesIndex;
use App\Livewire\MeterReadings\BulkInput;
use App\Livewire\Properties\Index as PropertiesIndex;
use App\Livewire\Rooms\Index as RoomsIndex;
use App\Livewire\Tenants\Index as TenantsIndex;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

// Halaman publik (tanpa login) untuk penghuni membuka tagihannya sendiri.
Route::get('/t/{invoice:public_token}', [PublicInvoiceController::class, 'show'])->name('publik.tagihan');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', Dashboard::class)->name('dashboard');

    Route::get('properties', PropertiesIndex::class)->name('properties.index');
    Route::get('rooms', RoomsIndex::class)->name('rooms.index');
    Route::get('tenants', TenantsIndex::class)->name('tenants.index');
    Route::get('leases', LeasesIndex::class)->name('leases.index');
    Route::get('charges', ChargesIndex::class)->name('charges.index');

    Route::get('meteran', BulkInput::class)->name('meter-readings.bulk');

    Route::get('tagihan', InvoicesIndex::class)->name('invoices.index');
    Route::get('tagihan/terbitkan', InvoicesGenerate::class)->name('invoices.generate');
    Route::get('tagihan/{invoice}', InvoicesShow::class)->name('invoices.show');
    Route::get('tagihan/{invoice}/pdf', [InvoicePdfController::class, 'show'])->name('invoices.pdf');

    Route::get('rekap/{period}/pdf', [InvoicePdfController::class, 'monthlyRecap'])->name('recap.pdf');
    Route::get('rekap/export', [ExportController::class, 'monthlyRecap'])->name('recap.export');

    Route::view('profile', 'profile')->name('profile');
});

require __DIR__.'/auth.php';
