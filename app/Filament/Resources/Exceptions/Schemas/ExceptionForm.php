<?php

namespace App\Filament\Resources\Exceptions\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ExceptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('exception_class')
                    ->label('Clase de excepción')
                    ->disabled(),
                Select::make('user_id')
                    ->label('Usuario')
                    ->relationship('user', 'name')
                    ->disabled(),
                Textarea::make('message')
                    ->label('Mensaje')
                    ->columnSpanFull()
                    ->disabled(),
                TextInput::make('code')
                    ->label('Código')
                    ->disabled(),
                TextInput::make('file')
                    ->label('Archivo')
                    ->disabled(),
                TextInput::make('line')
                    ->label('Línea')
                    ->numeric()
                    ->disabled(),
                TextInput::make('method')
                    ->label('Método HTTP')
                    ->disabled(),
                TextInput::make('ip_address')
                    ->label('IP')
                    ->disabled(),
                Textarea::make('url')
                    ->label('URL')
                    ->columnSpanFull()
                    ->disabled(),
                Textarea::make('context')
                    ->label('Contexto')
                    ->rows(5)
                    ->columnSpanFull()
                    ->formatStateUsing(fn (mixed $state): string => is_array($state) ? (string) json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : (string) ($state ?? ''))
                    ->disabled(),
                Textarea::make('trace')
                    ->label('Stack Trace')
                    ->rows(8)
                    ->columnSpanFull()
                    ->disabled(),
                Toggle::make('is_resolved')
                    ->label('Resuelta'),
                DateTimePicker::make('resolved_at')
                    ->label('Fecha de resolución'),
            ]);
    }
}
