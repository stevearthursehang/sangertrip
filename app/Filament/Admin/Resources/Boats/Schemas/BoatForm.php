<?php

namespace App\Filament\Admin\Resources\Boats\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BoatForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('owner_name')
                    ->required(),
                TextInput::make('boat_name')
                    ->default(null),
                TextInput::make('capacity')
                    ->required()
                    ->numeric(),
                TextInput::make('price_per_day')
                    ->required()
                    ->numeric(),
                Toggle::make('is_verified')
                    ->required(),
            ]);
    }
}
