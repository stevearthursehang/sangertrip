<?php

namespace App\Filament\Admin\Resources\Boats;

use App\Filament\Admin\Resources\Boats\Pages\CreateBoat;
use App\Filament\Admin\Resources\Boats\Pages\EditBoat;
use App\Filament\Admin\Resources\Boats\Pages\ListBoats;
use App\Filament\Admin\Resources\Boats\Schemas\BoatForm;
use App\Filament\Admin\Resources\Boats\Tables\BoatsTable;
use App\Models\Boat;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BoatResource extends Resource
{
    protected static ?string $model = Boat::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function canViewAny(): bool
    {
        return auth()->user()->hasRole('super_admin') || auth()->user()->can('view_any_boat');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasRole('super_admin') || auth()->user()->can('create_boat');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->hasRole('super_admin') || auth()->user()->can('update_boat');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->hasRole('super_admin') || auth()->user()->can('delete_boat');
    }

    public static function form(Schema $schema): Schema
    {
        return BoatForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BoatsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBoats::route('/'),
            'create' => CreateBoat::route('/create'),
            'edit' => EditBoat::route('/{record}/edit'),
        ];
    }
}
