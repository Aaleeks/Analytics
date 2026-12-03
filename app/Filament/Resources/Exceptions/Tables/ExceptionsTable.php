<?php

namespace App\Filament\Resources\Exceptions\Tables;

use App\Models\Exception as ExceptionRecord;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ExceptionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('exception_class')
                    ->label('Clase')
                    ->formatStateUsing(fn (string $state): string => class_basename($state))
                    ->tooltip(fn (ExceptionRecord $record): string => $record->exception_class)
                    ->badge()
                    ->color('danger')
                    ->searchable(),
                TextColumn::make('message')
                    ->label('Mensaje')
                    ->limit(55)
                    ->tooltip(fn (ExceptionRecord $record): string => $record->message)
                    ->searchable(),
                TextColumn::make('file')
                    ->label('Archivo')
                    ->formatStateUsing(fn (?string $state, ExceptionRecord $record): string => $state ? basename($state).':'.$record->line : '—')
                    ->tooltip(fn (ExceptionRecord $record): string => (string) $record->file)
                    ->searchable(),
                TextColumn::make('method')
                    ->label('Método')
                    ->badge()
                    ->placeholder('CLI'),
                TextColumn::make('user.name')
                    ->label('Usuario')
                    ->placeholder('Invitado')
                    ->searchable(),
                IconColumn::make('is_resolved')
                    ->label('Resuelta')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_resolved')
                    ->label('Estado de resolución')
                    ->trueLabel('Resueltas')
                    ->falseLabel('Pendientes'),
            ])
            ->recordActions([
                Action::make('resolve')
                    ->label('Marcar resuelta')
                    ->color('success')
                    ->visible(fn (ExceptionRecord $record): bool => ! $record->is_resolved)
                    ->action(fn (ExceptionRecord $record) => $record->markAsResolved()),
                EditAction::make()
                    ->label('Inspeccionar'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
