<?php

namespace App\Filament\Widgets;

use App\Enums\AnalyticKey;
use App\Models\Analytic;
use App\Models\Product;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class ProductFunnelTable extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Analíticas por producto (embudo hasta la compra)';

    public function table(Table $table): Table
    {
        return $table
            ->query(function (): Builder {
                return Product::query()
                    ->with('category')
                    ->withCount([
                        'analytics as views_count' => fn (Builder $q) => $q->where('key', AnalyticKey::ProductViewed->value),
                        'analytics as cart_adds_count' => fn (Builder $q) => $q->where('key', AnalyticKey::ProductAddedToCart->value),
                        'analytics as checkout_starts_count' => fn (Builder $q) => $q->where('key', AnalyticKey::CheckoutStarted->value),
                        'analytics as purchases_count' => fn (Builder $q) => $q->where('key', AnalyticKey::ProductPurchased->value),
                    ])
                    ->orderByDesc('purchases_count')
                    ->orderByDesc('views_count');
            })
            ->columns([
                TextColumn::make('name')
                    ->label('Producto')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label('Categoría')
                    ->badge(),
                TextColumn::make('price')
                    ->label('Precio')
                    ->money('EUR')
                    ->sortable(),
                TextColumn::make('search_appearances_count')
                    ->label('0. En búsquedas')
                    ->numeric()
                    ->state(fn (Product $record): int => Analytic::query()
                        ->where('key', AnalyticKey::ProductSearched->value)
                        ->whereJsonContains('metadata->product_ids', $record->id)
                        ->count()),
                TextColumn::make('views_count')
                    ->label('1. Vistas')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('cart_adds_count')
                    ->label('2. Al carrito')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('checkout_starts_count')
                    ->label('3. Checkout')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('purchases_count')
                    ->label('4. Comprado')
                    ->numeric()
                    ->badge()
                    ->color('success')
                    ->sortable(),
                TextColumn::make('conversion_rate')
                    ->label('Conversión')
                    ->state(function (Product $record): string {
                        $views = (int) ($record->views_count ?? 0);
                        $purchases = (int) ($record->purchases_count ?? 0);

                        if ($views === 0) {
                            return '0.0%';
                        }

                        return number_format(($purchases / $views) * 100, 1).'%';
                    }),
                TextColumn::make('stock')
                    ->label('Stock')
                    ->numeric()
                    ->sortable(),
            ]);
    }
}
