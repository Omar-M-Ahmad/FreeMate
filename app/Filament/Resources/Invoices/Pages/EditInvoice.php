<?php

namespace App\Filament\Resources\Invoices\Pages;

use App\Filament\Resources\Invoices\InvoiceResource;
use App\Mail\InvoiceMail;
use App\Models\Invoice;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Mail;

class EditInvoice extends EditRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('send_invoice')
                ->label('Send Invoice')
                ->icon('heroicon-o-paper-airplane')
                ->color('info')
                ->requiresConfirmation()
                ->modalHeading('Send Invoice to Client')
                ->modalDescription('This will email the PDF to the client and mark status as Sent.')
                ->action(function (Invoice $record) {
                    // Send Email
                    Mail::to($record->client->email)->send(new InvoiceMail($record));

                    // Update Status Email Sent
                    $record->update(['status' => 'sent']);

                    // Notify User
                    Notification::make()
                        ->title('Invoice Sent!')
                        ->body("Invoice has been sent to {$record->client->email}")
                        ->success()
                        ->send();
                }),

            Action::make('preview')
                ->label('Preview Invoice')
                ->icon('heroicon-o-eye')
                ->color('info')
                ->url(fn () => route('invoices.preview', $this->record))
                ->openUrlInNewTab(), // Opens in new tab for printing

            Action::make('download_pdf')
                ->label('Download PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->url(fn () => route('invoices.download', $this->record)) // Ensure this route exists
                ->openUrlInNewTab(), // Opens in new tab to trigger download

            DeleteAction::make(),
        ];
    }

    /**
     * This runs after the invoice and its items are saved.
     */
    protected function afterSave(): void
    {
        // Refresh the relationship to get latest items
        $this->record->load('items');

        $subTotal = $this->record->items->sum('total');
        $taxRate = 15.00;
        $taxAmount = $subTotal * ($taxRate / 100);
        $totalAmount = $subTotal + $taxAmount;

        // Update the invoice record directly
        $this->record->update([
            'sub_total' => $subTotal,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'total_amount' => $totalAmount,
        ]);
    }
}
