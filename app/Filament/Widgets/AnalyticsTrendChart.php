<?php

namespace App\Filament\Widgets;

use App\Enums\AnalyticKey;
use App\Models\Analytic;
use Filament\Widgets\ChartWidget;

class AnalyticsTrendChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Actividad de productos (últimos 7 días)';

    protected function getData(): array
    {
        $trackedKeys = [
            AnalyticKey::ProductViewed->value,
            AnalyticKey::ProductAddedToCart->value,
            AnalyticKey::ProductPurchased->value,
        ];

        $startDate = now()->subDays(6)->startOfDay();
        $records = Analytic::query()
            ->where('created_at', '>=', $startDate)
            ->whereIn('key', $trackedKeys)
            ->get(['key', 'created_at']);

        $labels = [];
        $viewsSeries = [];
        $cartSeries = [];
        $purchaseSeries = [];

        $grouped = $records->groupBy(fn (Analytic $analytic): string => $analytic->created_at->format('Y-m-d'));

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dateKey = $date->format('Y-m-d');
            $dayRecords = $grouped->get($dateKey, collect());

            $labels[] = $date->format('d/m');
            $viewsSeries[] = $dayRecords->where('key', AnalyticKey::ProductViewed->value)->count();
            $cartSeries[] = $dayRecords->where('key', AnalyticKey::ProductAddedToCart->value)->count();
            $purchaseSeries[] = $dayRecords->where('key', AnalyticKey::ProductPurchased->value)->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Vistas',
                    'data' => $viewsSeries,
                    'borderColor' => '#0ea5e9',
                    'backgroundColor' => 'rgba(14, 165, 233, 0.15)',
                ],
                [
                    'label' => 'Añadidos al carrito',
                    'data' => $cartSeries,
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.15)',
                ],
                [
                    'label' => 'Comprados',
                    'data' => $purchaseSeries,
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.15)',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
