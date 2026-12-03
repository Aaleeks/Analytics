<?php

namespace App\Filament\Resources\Analytics\Tables;

use App\Enums\AnalyticKey;
use App\Models\Analytic;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AnalyticsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('key')
                    ->label('Key / Evento')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => AnalyticKey::tryFrom($state)?->getLabel() ?? $state)
                    ->color(fn (string $state): string => AnalyticKey::tryFrom($state)?->getColor() ?? 'gray')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('product.name')
                    ->label('Producto')
                    ->placeholder('—')
                    ->searchable(),
                TextColumn::make('order.order_number')
                    ->label('Pedido')
                    ->placeholder('—')
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('Usuario')
                    ->placeholder('Invitado')
                    ->searchable(),
                TextColumn::make('metadata')
                    ->label('Metadatos')
                    ->formatStateUsing(function (mixed $state): string {
                        if ($state === null || $state === []) {
                            return '—';
                        }

                        return is_array($state)
                            ? (string) json_encode($state, JSON_UNESCAPED_UNICODE)
                            : (string) $state;
                    })
                    ->limit(45)
                    ->toggleable(),
                TextColumn::make('ip_address')
                    ->label('IP')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('url')
                    ->label('URL')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('key')
                    ->label('Tipo de evento')
                    ->options(AnalyticKey::class),
                SelectFilter::make('product_id')
                    ->label('Producto')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('user_id')
                    ->label('Usuario')
                    ->relationship('user', 'name')
                    ->searchable(),
            ])
            ->recordActions([
                ViewAction::make()
                    ->modalHeading(fn (Analytic $record): string => $record->keyLabel()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
