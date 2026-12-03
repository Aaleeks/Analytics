<?php

namespace App\Filament\Resources\Orders\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Productos del pedido';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')
                    ->label('Producto')
                    ->relationship('product', 'name'),
                TextInput::make('product_name')
                    ->label('Nombre')
                    ->required()
                    ->maxLength(255),
                TextInput::make('product_sku')
                    ->label('SKU')
                    ->maxLength(255),
                TextInput::make('unit_price')
                    ->label('Precio unitario')
                    ->numeric()
                    ->prefix('€')
                    ->required(),
                TextInput::make('quantity')
                    ->label('Cantidad')
                    ->numeric()
                    ->required(),
                TextInput::make('subtotal')
                    ->label('Subtotal')
                    ->numeric()
                    ->prefix('€')
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('product_name')
            ->columns([
                TextColumn::make('product_name')
                    ->label('Producto')
                    ->searchable(),
                TextColumn::make('product_sku')
                    ->label('SKU')
                    ->placeholder('—'),
                TextColumn::make('unit_price')
                    ->label('Precio unitario')
                    ->money('EUR'),
                TextColumn::make('quantity')
                    ->label('Cantidad')
                    ->numeric(),
                TextColumn::make('subtotal')
                    ->label('Subtotal')
                    ->money('EUR'),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
