<?php

namespace App\Filament\Admin\Resources\Guides\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class GuideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Textarea::make('bio')
                    ->default(null)
                    ->columnSpanFull(),
                Select::make('license_type')
                    ->options(['climbing' => 'Climbing', 'diving' => 'Diving', 'general' => 'General'])
                    ->required(),
                FileUpload::make('license_file')
                    ->directory('guide-licenses')
                    ->visibility('private')
                    ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                    ->maxSize(5120)
                    ->downloadable()
                    ->openable(),
                TextInput::make('price_per_group')
                    ->required()
                    ->numeric(),
                TextInput::make('max_guests')
                    ->required()
                    ->numeric()
                    ->default(4),
                Toggle::make('is_verified')
                    ->required(),
            ]);
    }
}
