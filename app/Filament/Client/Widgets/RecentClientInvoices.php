<?php

namespace App\Filament\Client\Widgets;

use App\Models\Invoice;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentClientInvoices extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected function getTableHeading(): string
    {
        return __('My Recent Invoices');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Invoice::query()->where('client_id', auth()->id())->latest()->limit(5)
            )
            ->searchable(false)
            ->columns([
                TextColumn::make('invoice_number')
                    ->label(__('Invoice #'))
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
            ->headerActions([
                Action::make('download')
                    ->label(__('Download PDF'))
                    ->url(fn(?Invoice $record): ?string => $record ? route('invoices.download', $record) : null)
                    ->icon('heroicon-m-arrow-down-tray')
                    ->color('success'),
            ])
            ->paginated(false)
            ->contentFooter(view('filament.widgets.table-footer', [
                'url' => route('filament.client.resources.invoices.index'),
                'label' => __('View More'),
            ]));
    }
}
