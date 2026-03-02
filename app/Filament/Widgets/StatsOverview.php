<?php

namespace App\Filament\Widgets;

use App\Models\Client;
use App\Models\Invoice;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        return [
            Stat::make('Total Revenue', Invoice::where('status', 'paid')->sum('total_amount') . ' SAR')
                ->description('Total earnings from paid invoices')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
            
            Stat::make('Pending Invoices', Invoice::where('status', 'sent')->count())
                ->description('Invoices waiting for payment')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Total Clients', Client::count())
                ->description('Total registered clients')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary'),
        ];
    }
}
