<?php

namespace App\Filament\Client\Widgets;

use App\Models\Invoice;
use Filament\Widgets\Widget;

class ClientWelcomeWidget extends Widget
{
    protected string $view = 'filament.client.widgets.client-welcome-widget';

    // Pass data to the view
    protected function getViewData(): array
    {
        $client = auth()->user(); // The logged-in client

        $unpaidInvoices = Invoice::where('client_id', $client->uuid)
            ->whereIn('status', ['sent', 'draft'])
            ->count();

        $totalDue = Invoice::where('client_id', $client->uuid)
            ->where('status', 'sent')
            ->sum('total_amount');

        return [
            'client' => $client,
            'unpaidInvoices' => $unpaidInvoices,
            'totalDue' => number_format($totalDue, 2),
        ];
    }
}
