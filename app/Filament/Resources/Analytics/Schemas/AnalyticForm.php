<?php

namespace App\Filament\Resources\Analytics\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AnalyticForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('key')
                    ->label('Key')
                    ->disabled(),
                Select::make('user_id')
                    ->label('Usuario')
                    ->relationship('user', 'name')
                    ->disabled(),
                Select::make('product_id')
                    ->label('Producto')
                    ->relationship('product', 'name')
                    ->disabled(),
                Select::make('order_id')
                    ->label('Pedido')
                    ->relationship('order', 'order_number')
                    ->disabled(),
                TextInput::make('session_id')
                    ->label('Sesión')
                    ->disabled(),
                TextInput::make('ip_address')
                    ->label('Dirección IP')
                    ->disabled(),
                TextInput::make('url')
                    ->label('URL')
                    ->columnSpanFull()
                    ->disabled(),
                Textarea::make('user_agent')
                    ->label('User Agent')
                    ->columnSpanFull()
                    ->disabled(),
                Textarea::make('metadata')
                    ->label('Metadatos JSON')
                    ->rows(5)
                    ->columnSpanFull()
                    ->formatStateUsing(fn (mixed $state): string => is_array($state) ? (string) json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : (string) ($state ?? ''))
                    ->disabled(),
            ]);
    }
}
