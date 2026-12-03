<?php

namespace App\Filament\Resources\Analytics;

use App\Filament\Resources\Analytics\Pages\ListAnalytics;
use App\Filament\Resources\Analytics\Schemas\AnalyticForm;
use App\Filament\Resources\Analytics\Tables\AnalyticsTable;
use App\Models\Analytic;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AnalyticResource extends Resource
{
    protected static ?string $model = Analytic::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBarSquare;

    protected static string|UnitEnum|null $navigationGroup = 'Analíticas y Errores';

    protected static ?string $navigationLabel = 'Analíticas';

    protected static ?string $modelLabel = 'Analítica';

    protected static ?string $pluralModelLabel = 'Analíticas';

    protected static ?int $navigationSort = 1;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return AnalyticForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AnalyticsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAnalytics::route('/'),
        ];
    }
}
