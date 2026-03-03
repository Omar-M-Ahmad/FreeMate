<?php

namespace App\Filament\Client\Resources\Invoices\Tables;

use App\Models\Invoice;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InvoicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('invoice_number')
                    ->searchable()
                    ->label('Invoice #'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'sent' => 'info',
                        'draft' => 'gray',
                        default => 'primary',
                    }),
                TextColumn::make('total_amount')
                    ->money('SAR')
                    ->label('Amount'),
                TextColumn::make('due_date')
                    ->date()
                    ->label('Due Date'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()->url(fn (Invoice $record): string => route('client.invoices.show', $record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
