<?php

namespace App\Filament\Admin\Resources\Guides;

use App\Filament\Admin\Resources\Guides\Pages\CreateGuide;
use App\Filament\Admin\Resources\Guides\Pages\EditGuide;
use App\Filament\Admin\Resources\Guides\Pages\ListGuides;
use App\Filament\Admin\Resources\Guides\Pages\ViewGuide;
use App\Filament\Admin\Resources\Guides\Schemas\GuideForm;
use App\Filament\Admin\Resources\Guides\Schemas\GuideInfolist;
use App\Filament\Admin\Resources\Guides\Tables\GuidesTable;
use App\Models\Guide;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class GuideResource extends Resource
{
    protected static ?string $model = Guide::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function canViewAny(): bool
    {
        return auth()->user()->hasRole('super_admin') || auth()->user()->can('view_any_guide');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasRole('super_admin') || auth()->user()->can('create_guide');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->hasRole('super_admin') || auth()->user()->can('update_guide');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->hasRole('super_admin') || auth()->user()->can('delete_guide');
    }

    public static function form(Schema $schema): Schema
    {
        return GuideForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return GuideInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GuidesTable::configure($table);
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
            'index' => ListGuides::route('/'),
            'create' => CreateGuide::route('/create'),
            'view' => ViewGuide::route('/{record}'),
            'edit' => EditGuide::route('/{record}/edit'),
        ];
    }
}
