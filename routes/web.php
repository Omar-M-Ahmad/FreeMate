<?php

use App\Http\Controllers\InvoiceController;
use App\Models\Invoice;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});

// Route for Preview (Browser View)
Route::get('/invoices/{invoice}/preview', function (Invoice $invoice) {
    // Calculate RTL based on client language
    $isRtl = $invoice->client->preferred_language === 'ar';

    return view('invoices.preview', compact('invoice', 'isRtl'));
})->name('invoices.preview');

// Route for Download (PDF) - We will handle this in Controller next
Route::get('/invoices/{invoice}/download', [InvoiceController::class, 'download'])
    ->name('invoices.download');

// Client Portal Routes (Publicly viewable if UUID is known, or protected)
Route::get('/portal/invoices/{invoice}/show', function (Invoice $invoice) {
    $isRtl = $invoice->client->preferred_language === 'ar';

    return view('invoices.preview', compact('invoice', 'isRtl'));
})->name('client.invoices.show');
