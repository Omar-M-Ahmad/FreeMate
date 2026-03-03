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
        'md' => 2,
        'xl' => 3,
    ];

    protected function getStats(): array
    {
        $totalRevenue = Invoice::where('status', 'paid')->sum('total_amount');
        $pendingRevenue = Invoice::where('status', 'sent')->sum('total_amount');
        $clientCount = Client::count();

        return [
            Stat::make('Total Revenue', number_format($totalRevenue, 2) . ' SAR')
                ->description('Net earnings from paid invoices')
                ->descriptionIcon('heroicon-m-banknotes')
                ->chart([7, 10, 5, 2, 21, 32, 45])
                ->color('success'),

            Stat::make('Pending Balance', number_format($pendingRevenue, 2) . ' SAR')
                ->description('Outstanding payments in pipeline')
                ->descriptionIcon('heroicon-m-clock')
                ->chart([15, 4, 10, 2, 12, 4, 11])
                ->color('warning'),

            Stat::make('Active Clients', $clientCount)
                ->description('Growing community of users')
                ->descriptionIcon('heroicon-m-user-group')
                ->chart([3, 5, 8, 12, 15, 18, 22])
                ->color('info'),
        ];
    }
}
