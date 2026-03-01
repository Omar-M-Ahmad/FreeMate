<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class InvoiceRevenueChart extends ChartWidget
{
    protected ?string $heading = 'Revenue Overview (Last 6 Months)';

    protected string $color = 'info';

    // protected int | string | null $maxHeight = '300px';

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
                    'fill' => 'start', // Fill area under the line
                    'backgroundColor' => 'rgba(54, 162, 235, 0.2)',
                    'borderColor' => 'rgb(54, 162, 235)',
                    'tension' => 0.4, // Smooth curve
                ],
            ],
            'labels' => $data->map(function ($item) {
                return now()->month($item->month)->format('M');
            })->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line'; // You can change this to 'bar', 'pie', etc. based on your preference
    }
}
