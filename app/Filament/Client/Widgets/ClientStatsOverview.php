<?php

namespace App\Filament\Client\Widgets;

use App\Models\Invoice;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ClientStatsOverview extends BaseWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $clientId = auth()->id();

        $paidRevenue = Invoice::where('client_id', $clientId)->where('status', 'paid')->sum('total_amount');
        $pendingRevenue = Invoice::where('client_id', $clientId)->where('status', 'sent')->sum('total_amount');
        $totalInvoices = Invoice::where('client_id', $clientId)->count();

        return [
            Stat::make(__('Total Paid Invoices'), number_format($paidRevenue, 2) . ' SAR')
                ->description(__('Amount of all paid bills'))
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),

            Stat::make(__('Pending Payments'), number_format($pendingRevenue, 2) . ' SAR')
                ->description(__('Amount due to be paid'))
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make(__('Total Invoices'), $totalInvoices)
                ->description(__('Number of invoices in your account'))
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),
        ];
    }
}
