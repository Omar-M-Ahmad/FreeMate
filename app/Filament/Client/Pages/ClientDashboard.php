<?php

namespace App\Filament\Client\Pages;

use App\Filament\Client\Widgets\ClientStatsOverview;
use App\Filament\Client\Widgets\RecentClientInvoices;
use BackedEnum;
use Filament\Pages\Dashboard as BaseDashboard;

class ClientDashboard extends BaseDashboard
{
    // protected static string $view = 'filament.client.pages.client-dashboard';

    protected static ?string $title = 'My Portal';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home';

    public function getWidgets(): array
    {
        return [
            ClientStatsOverview::class,
            RecentClientInvoices::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return [
            'default' => 1,
            'md' => 2,
            'lg' => 3,
        ];
    }
}
