<?php

namespace App\Filament\Admin\Resources\Hotels\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class HotelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Textarea::make('address')
                    ->default(null)
                    ->columnSpanFull(),
                Toggle::make('partner_external')
                    ->required(),
                TextInput::make('contact_phone')
                    ->tel()
                    ->default(null),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->default(null),
                Select::make('admin_user_id')
                    ->relationship('adminUser', 'name')
                    ->default(null),
                Toggle::make('is_verified')
                    ->required(),
            ]);
    }
}
