<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\ShippingStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('order_number')
                    ->label('Nº Pedido')
                    ->required(),
                Select::make('user_id')
                    ->label('Usuario')
                    ->relationship('user', 'name'),
                Select::make('shipping_status')
                    ->label('Estado de envío')
                    ->options(ShippingStatus::class)
                    ->default(ShippingStatus::Pending->value)
                    ->required(),
                TextInput::make('total_amount')
                    ->label('Total')
                    ->required()
                    ->numeric()
                    ->prefix('€'),
                TextInput::make('shipping_name')
                    ->label('Nombre de envío')
                    ->required(),
                TextInput::make('shipping_email')
                    ->label('Email de envío')
                    ->email()
                    ->required(),
                TextInput::make('shipping_phone')
                    ->label('Teléfono')
                    ->tel(),
                TextInput::make('shipping_address')
                    ->label('Dirección')
                    ->required(),
                TextInput::make('shipping_city')
                    ->label('Ciudad')
                    ->required(),
                TextInput::make('shipping_postal_code')
                    ->label('Código postal')
                    ->required(),
                Textarea::make('notes')
                    ->label('Notas')
                    ->columnSpanFull(),
                DateTimePicker::make('shipped_at')
                    ->label('Fecha de envío'),
                DateTimePicker::make('delivered_at')
                    ->label('Fecha de entrega'),
            ]);
    }
}
