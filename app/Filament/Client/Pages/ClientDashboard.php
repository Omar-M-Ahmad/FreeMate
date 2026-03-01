<?php

namespace App\Filament\Client\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use App\Filament\Client\Widgets\ClientWelcomeWidget;
use BackedEnum;

class ClientDashboard extends BaseDashboard
{
    // protected static string $view = 'filament.client.pages.client-dashboard';

    protected static ?string $title = 'My Portal';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home';

    public function getWidgets(): array
    {
        return [
            // We will create a custom "Welcome Widget" next
            ClientWelcomeWidget::class,
        ];
    }
}
