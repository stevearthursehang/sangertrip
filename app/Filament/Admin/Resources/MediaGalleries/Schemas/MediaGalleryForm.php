<?php

namespace App\Filament\Admin\Resources\MediaGalleries\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MediaGalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),

                Select::make('type')
                    ->options([
                        'image' => 'Image',
                        'video' => 'Video',
                        'blog' => 'Blog',
                    ])
                    ->required(),

                FileUpload::make('file_url')
                    ->directory('media-gallery')
                    ->visibility('public')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif', 'video/mp4'])
                    ->maxSize(10240)
                    ->required(),

                Textarea::make('description')
                    ->maxLength(1000)
                    ->rows(4),

                TextInput::make('social_facebook')
                    ->url()
                    ->placeholder('https://facebook.com/...'),

                TextInput::make('social_instagram')
                    ->url()
                    ->placeholder('https://instagram.com/...'),

                TextInput::make('social_xtwitter')
                    ->url()
                    ->placeholder('https://x.com/...'),

                Toggle::make('published')
                    ->default(false),
            ]);
    }
}
