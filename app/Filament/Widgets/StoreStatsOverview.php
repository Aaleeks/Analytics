<?php

namespace App\Filament\Widgets;

use App\Enums\AnalyticKey;
use App\Enums\ShippingStatus;
use App\Models\Analytic;
use App\Models\Exception as ExceptionRecord;
use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StoreStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $revenue = (float) Order::query()
            ->where('shipping_status', '!=', ShippingStatus::Cancelled->value)
            ->sum('total_amount');

        $ordersCount = Order::query()->count();
        $pendingOrders = Order::query()
            ->where('shipping_status', ShippingStatus::Pending->value)
            ->count();

        $viewsCount = Analytic::query()
            ->where('key', AnalyticKey::ProductViewed->value)
            ->count();

        $purchasesCount = Analytic::query()
            ->where('key', AnalyticKey::ProductPurchased->value)
            ->count();

        $conversionRate = $viewsCount > 0
            ? round(($purchasesCount / $viewsCount) * 100, 1)
            : 0.0;

        $totalAnalytics = Analytic::query()->count();
        $unresolvedExceptions = ExceptionRecord::query()
            ->where('is_resolved', false)
            ->count();

        return [
            Stat::make('Ingresos totales', number_format($revenue, 2).' €')
                ->description("{$ordersCount} pedidos ({$pendingOrders} pendientes)")
                ->color('success'),
            Stat::make('Conversión vista -> compra', "{$conversionRate}%")
                ->description("{$purchasesCount} compras de {$viewsCount} vistas")
                ->color('primary'),
            Stat::make('Eventos analíticos', number_format($totalAnalytics))
                ->description('Pasos de producto y usuario registrados')
                ->color('info'),
            Stat::make('Excepciones abiertas', (string) $unresolvedExceptions)
                ->description($unresolvedExceptions > 0 ? 'Requieren revisión' : 'Sin errores pendientes')
                ->color($unresolvedExceptions > 0 ? 'danger' : 'success'),
        ];
    }
}
