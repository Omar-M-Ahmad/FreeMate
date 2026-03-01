<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class InvoiceRevenueChart extends ChartWidget
{
    protected ?string $heading = 'Revenue Overview (Last 6 Months)';

    protected string $color = 'primary';

    protected function getData(): array
    {
        $data = Invoice::select(
            DB::raw('SUM(total_amount) as total'),
            DB::raw('MONTH(issue_date) as month')
        )
            ->where('status', 'paid')
            ->where('issue_date', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Revenue (SAR)',
                    'data' => $data->pluck('total')->toArray(),
                    'backgroundColor' => 'rgba(59, 130, 246, 0.5)',
                    'borderColor' => 'rgb(59, 130, 246)',
                ],
            ],
            'labels' => $data->map(function ($item) {
                // Translate month number to name
                return \Carbon\Carbon::create()->month($item->month)->format('M');
            })->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar'; // or 'line'
    }
}
