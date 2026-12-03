<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Enums\ShippingStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('order_number')
                    ->label('Nº Pedido')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Cliente')
                    ->placeholder('Cuenta eliminada')
                    ->searchable(),
                TextColumn::make('shipping_status')
                    ->label('Estado de envío')
                    ->badge()
                    ->sortable(),
                TextColumn::make('items_count')
                    ->label('Productos')
                    ->counts('items')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('total_amount')
                    ->label('Total')
                    ->money('EUR')
                    ->sortable(),
                TextColumn::make('shipping_city')
                    ->label('Ciudad')
                    ->searchable(),
                TextColumn::make('shipped_at')
                    ->label('Enviado el')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('—')
                    ->sortable(),
                TextColumn::make('delivered_at')
                    ->label('Entregado el')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('—')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('shipping_status')
                    ->label('Estado de envío')
                    ->options(ShippingStatus::class),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
