<?php

namespace App\Filament\Resources\Invoices\Pages;

use App\Filament\Resources\Invoices\InvoiceResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditInvoice extends EditRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')
                ->label('Preview Invoice')
                ->icon('heroicon-o-eye')
                ->color('info')
                ->url(fn() => route('invoices.preview', $this->record))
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
