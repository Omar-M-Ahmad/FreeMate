<?php

namespace App\Mail;

use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use PDF; // Use the short alias provided by the package

class InvoiceMail extends Mailable // implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $invoice;
    public $clientName;
    public $companyName;

    /**
     * Create a new message instance.
     */
    public function __construct($invoice)
    {
        $this->invoice = $invoice;
        $this->clientName = $invoice->client->name;
        $this->companyName = Setting::get('company_name', 'Our Company');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Invoice #{$this->invoice->invoice_number} from {$this->companyName}",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.invoice',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        // Generate PDF
        $isRtl = $this->invoice->client->preferred_language === 'ar';
        $data = ['invoice' => $this->invoice, 'isRtl' => $isRtl];

        $pdf = PDF::loadView('invoices.preview', $data);
        $fileName = 'invoice-' . $this->invoice->invoice_number . '.pdf';

        return [
            Attachment::fromData(fn() => $pdf->output(), $fileName)
                ->withMime('application/pdf'),
        ];
    }
}
