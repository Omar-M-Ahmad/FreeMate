<?php

namespace App\Filament\Client\Widgets;

use App\Models\Invoice;
use Filament\Widgets\Widget;

class QuickDownloadLatestInvoice extends Widget
{
    protected static ?int $sort = 1;

    protected string $view = 'filament.client.widgets.quick-download-latest-invoice';

    protected int|string|array $columnSpan = 1;

    protected function getViewData(): array
    {
        $latestInvoice = Invoice::where('client_id', auth()->id())
            ->latest()
            ->first();

        return [
            'invoice' => $latestInvoice,
        ];
    }
}
