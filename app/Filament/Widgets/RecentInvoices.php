<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentInvoices extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected function getTableHeading(): string
    {
        return __('Recent Invoices');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Invoice::query()->latest()->limit(5)
            )
            ->searchable(false)
            ->columns([
                TextColumn::make('invoice_number')
                    ->label(__('Invoice #'))
                    ->sortable(),
                TextColumn::make('client.name')
                    ->label(__('Client'))
                    ->sortable(),
                TextColumn::make('issue_date')
                    ->label(__('Issue Date'))
                    ->date()
                    ->sortable(),
                TextColumn::make('total_amount')
                    ->label(__('Amount'))
                    ->money('SAR')
                    ->sortable(),
                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'draft' => 'gray',
                        'sent' => 'info',
                        'paid' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => __($state)),
            ])
            ->recordActions([
                EditAction::make()
                    ->url(fn(?Invoice $record): ?string => $record ? route('filament.admin.resources.invoices.edit', $record) : null),
            ])
            ->paginated(false)
            ->contentFooter(view('filament.widgets.table-footer', [
                'url' => route('filament.admin.resources.invoices.index'),
                'label' => __('View More'),
            ]));
    }
}
