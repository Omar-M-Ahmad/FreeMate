<?php

use App\Models\Invoice;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/invoices/{invoice}/preview', function (Invoice $invoice) {
    return view('invoices.preview', compact('invoice'));
})->name('invoices.preview');