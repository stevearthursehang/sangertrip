<?php

namespace App\Filament\Admin\Resources\Porters\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PorterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('daily_rate')
                    ->required()
                    ->numeric(),
            ]);
    }
}
