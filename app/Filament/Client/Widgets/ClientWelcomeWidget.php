<?php

namespace App\Filament\Client\Widgets;

use App\Models\Invoice;
use Filament\Widgets\Widget;

class ClientWelcomeWidget extends Widget
{
    protected string $view = 'filament.client.widgets.client-welcome-widget';

    protected int | string | array $columnSpan = 'full'; // Make the widget span the full width of the dashboard

    // Pass data to the view
    protected function getViewData(): array
    {
        return [
            'client' => auth()->user(),
            'totalDue' => Invoice::where('client_id', auth()->id())->where('status', 'sent')->sum('total_amount'),
        ];
    }
}
