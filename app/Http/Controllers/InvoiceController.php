<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use PDF; // Use the short alias provided by the package

class InvoiceController extends Controller
{
    public function download(Invoice $invoice)
    {
        $invoice->load('items', 'client');

        // Logic for dynamic language direction
        $isRtl = $invoice->client->preferred_language === 'ar';

        $data = [
            'invoice' => $invoice,
            'isRtl' => $isRtl,
        ];

        // Load the view and pass data
        $pdf = PDF::loadView('invoices.preview', $data);

        // Return download
        return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
    }
}
