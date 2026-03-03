<?php

namespace App\Observers;

use App\Models\Invoice;

class InvoiceObserver
{
    /**
     * Handle the Invoice "creating" event.
     *
     * @param  \App\Models\Invoice  $invoice
     * @return void
     */
    public function creating(Invoice $invoice): void
    {
        // If invoice number is not set, generate it automatically
        if (empty($invoice->invoice_number)) {
            $invoice->invoice_number = Invoice::generateInvoiceNumber();
        }
    }
}
