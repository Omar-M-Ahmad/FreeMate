<?php

namespace App\Filament\Client\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Widgets\AccountWidget;
use App\Filament\Client\Widgets\ClientWelcomeWidget;

class ClientDashboard extends BaseDashboard
{
    protected static string $routePath = '/';
    protected static ?string $title = 'My Portal';

    public function getWidgets(): array
    {
        return [
            AccountWidget::class, // Shows profile and logout button
            // We will create a custom "Welcome Widget" next
            ClientWelcomeWidget::class,
        ];
    }
}
