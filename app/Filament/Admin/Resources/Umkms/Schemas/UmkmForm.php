<?php

namespace App\Filament\Admin\Resources\Umkms\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class UmkmForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\Section::make('Informasi Dasar')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->label('Nama UMKM'),

                        Forms\Components\Select::make('category')
                            ->options([
                                'kuliner' => 'Kuliner',
                                'kerajinan' => 'Kerajinan',
                                'fashion' => 'Fashion',
                                'pertanian' => 'Pertanian',
                                'perikanan' => 'Perikanan',
                                'lainnya' => 'Lainnya',
                            ])
                            ->required()
                            ->label('Kategori'),

                        Forms\Components\Textarea::make('description')
                            ->required()
                            ->rows(4)
                            ->label('Deskripsi'),

                        Forms\Components\TextInput::make('location')
                            ->required()
                            ->maxLength(255)
                            ->label('Lokasi'),

                        Forms\Components\TextInput::make('contact_person')
                            ->required()
                            ->maxLength(255)
                            ->label('Kontak Person'),

                        Forms\Components\TextInput::make('phone')
                            ->required()
                            ->tel()
                            ->maxLength(20)
                            ->label('Nomor Telepon'),

                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->maxLength(255)
                            ->label('Email'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Alamat & Lokasi')
                    ->schema([
                        Forms\Components\Textarea::make('address')
                            ->required()
                            ->rows(3)
                            ->label('Alamat Lengkap'),

                        Forms\Components\TextInput::make('latitude')
                            ->numeric()
                            ->step(0.000001)
                            ->label('Latitude'),

                        Forms\Components\TextInput::make('longitude')
                            ->numeric()
                            ->step(0.000001)
                            ->label('Longitude'),
                    ])
                    ->columns(1),

                Forms\Components\Section::make('Media & Status')
                    ->schema([
                        Forms\Components\FileUpload::make('images')
                            ->multiple()
                            ->image()
                            ->directory('umkm')
                            ->maxSize(2048)
                            ->label('Gambar UMKM'),

                        Forms\Components\Toggle::make('is_featured')
                            ->label('UMKM Unggulan'),

                        Forms\Components\Toggle::make('is_active')
                            ->default(true)
                            ->label('Aktif'),
                    ])
                    ->columns(2),
            ]);
    }
}
