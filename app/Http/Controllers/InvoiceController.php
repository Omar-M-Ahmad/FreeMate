<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use PDF; // Use the short alias provided by the package

class InvoiceController extends Controller
{
    public function download(Invoice $invoice)
    {
        // Security: Ensure the invoice belongs to the authenticated client
        // This handles cases where a client guesses another client's invoice UUID
        if (auth()->guard('client')->check()) {
            abort_if($invoice->client_id !== auth()->guard('client')->id(), 403);
        }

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
