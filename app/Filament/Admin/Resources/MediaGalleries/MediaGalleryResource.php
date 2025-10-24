<?php

namespace App\Filament\Admin\Resources\MediaGalleries;

use App\Filament\Admin\Resources\MediaGalleries\Pages\CreateMediaGallery;
use App\Filament\Admin\Resources\MediaGalleries\Pages\EditMediaGallery;
use App\Filament\Admin\Resources\MediaGalleries\Pages\ListMediaGalleries;
use App\Filament\Admin\Resources\MediaGalleries\Schemas\MediaGalleryForm;
use App\Filament\Admin\Resources\MediaGalleries\Tables\MediaGalleriesTable;
use App\Models\MediaGallery;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MediaGalleryResource extends Resource
{
    protected static ?string $model = MediaGallery::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';

    public static function canViewAny(): bool
    {
        return auth()->user()->hasRole('super_admin') || auth()->user()->can('view_any_media_gallery');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasRole('super_admin') || auth()->user()->can('create_media_gallery');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->hasRole('super_admin') || auth()->user()->can('update_media_gallery');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->hasRole('super_admin') || auth()->user()->can('delete_media_gallery');
    }

    public static function form(Schema $schema): Schema
    {
        return MediaGalleryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MediaGalleriesTable::configure($table);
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
            'index' => ListMediaGalleries::route('/'),
            'create' => CreateMediaGallery::route('/create'),
            'edit' => EditMediaGallery::route('/{record}/edit'),
        ];
    }
}
