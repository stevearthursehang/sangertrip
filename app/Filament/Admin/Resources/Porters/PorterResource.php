<?php

namespace App\Filament\Admin\Resources\Porters;

use App\Filament\Admin\Resources\Porters\Pages\CreatePorter;
use App\Filament\Admin\Resources\Porters\Pages\EditPorter;
use App\Filament\Admin\Resources\Porters\Pages\ListPorters;
use App\Filament\Admin\Resources\Porters\Schemas\PorterForm;
use App\Filament\Admin\Resources\Porters\Tables\PortersTable;
use App\Models\Porter;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PorterResource extends Resource
{
    protected static ?string $model = Porter::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'php artisan db:seed --class=AdminUserSeeder';

    public static function form(Schema $schema): Schema
    {
        return PorterForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PortersTable::configure($table);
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
            'index' => ListPorters::route('/'),
            'create' => CreatePorter::route('/create'),
            'edit' => EditPorter::route('/{record}/edit'),
        ];
    }
}
