<?php

namespace App\Filament\Widgets;

use App\Models\Client;
use App\Models\Invoice;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = [
        'md' => 1,
        'xl' => 1,
    ];

    protected function getColumns(): int
    {
        return 1;
    }

    protected function getStats(): array
    {
        $totalRevenue = Invoice::where('status', 'paid')->sum('total_amount');
        $pendingRevenue = Invoice::where('status', 'sent')->sum('total_amount');
        $totalClients = Client::count();

        return [
            Stat::make('Total Revenue', number_format($totalRevenue, 2) . ' SAR')
                ->description('Net earnings from paid invoices')
                ->descriptionIcon('heroicon-m-banknotes')
                ->chart([7, 10, 5, 2, 21, 32, 45])
                ->color('success'),

            Stat::make(__('Pending Balance'), number_format($pendingRevenue, 2) . ' SAR')
                ->description(__('Amount due from sent invoices'))
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make(__('Total Clients'), $totalClients)
                ->description(__('Total number of registered clients'))
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),
        ];
    }
}
