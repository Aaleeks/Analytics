<?php

namespace App\Filament\Widgets;

use App\Enums\AnalyticKey;
use App\Models\Analytic;
use Filament\Widgets\ChartWidget;

class ProductFunnelChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Embudo de conversión de productos';

    protected function getData(): array
    {
        $steps = AnalyticKey::funnelSteps();
        $keys = array_map(fn (AnalyticKey $key): string => $key->value, $steps);

        $counts = Analytic::query()
            ->whereIn('key', $keys)
            ->groupBy('key')
            ->select('key')
            ->selectRaw('COUNT(*) as aggregate')
            ->pluck('aggregate', 'key');

        return [
            'datasets' => [
                [
                    'label' => 'Eventos registrados',
                    'data' => array_map(fn (AnalyticKey $key): int => (int) ($counts[$key->value] ?? 0), $steps),
                    'backgroundColor' => [
                        'rgba(100, 116, 139, 0.75)',
                        'rgba(14, 165, 233, 0.75)',
                        'rgba(245, 158, 11, 0.75)',
                        'rgba(249, 115, 22, 0.75)',
                        'rgba(16, 185, 129, 0.85)',
                    ],
                ],
            ],
            'labels' => array_map(fn (AnalyticKey $key): string => $key->getLabel(), $steps),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
