<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class InvoiceRevenueChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = [
        'md' => 1,
        'xl' => 1,
    ];

    protected string | null $maxHeight = '350px';

    protected function getOptions(): array
    {
        return [
            'locale' => 'en-US',
            'scales' => [
                'y' => [
                    'ticks' => [
                        'callback' => "function(value) { return value.toLocaleString('en-US'); }",
                    ],
                ],
            ],
        ];
    }

    protected function getData(): array
    {
        $data = Invoice::select(
            DB::raw('SUM(total_amount) as total'),
            DB::raw('YEAR(issue_date) as year'),
            DB::raw('MONTH(issue_date) as month')
        )
            ->where('status', 'paid')
            ->where('issue_date', '>=', now()->subMonths(6)->startOfMonth())
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Revenue (SAR)',
                    'data' => $data->pluck('total')->map(fn($total) => (float) $total)->toArray(),
                    'fill' => 'start',
                    'backgroundColor' => 'rgba(99, 102, 241, 0.1)',
                    'borderColor' => 'rgb(99, 102, 241)',
                    'borderWidth' => 3,
                    'pointRadius' => 4,
                    'pointBackgroundColor' => 'rgb(99, 102, 241)',
                    'tension' => 0.45,
                ],
            ],
            'labels' => $data->map(function ($item) {
                return Carbon::createFromDate($item->year, $item->month, 1)->format('M Y');
            })->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line'; // You can change this to 'bar', 'pie', etc. based on your preference
    }
}
