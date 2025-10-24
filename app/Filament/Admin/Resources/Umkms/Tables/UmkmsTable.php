<?php

namespace App\Filament\Admin\Resources\Umkms\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables;
use Filament\Tables\Table;

class UmkmsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Nama UMKM'),

                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'kuliner' => 'success',
                        'kerajinan' => 'warning',
                        'fashion' => 'info',
                        'pertanian' => 'success',
                        'perikanan' => 'primary',
                        default => 'gray',
                    })
                    ->label('Kategori'),

                Tables\Columns\TextColumn::make('location')
                    ->searchable()
                    ->label('Lokasi'),

                Tables\Columns\TextColumn::make('contact_person')
                    ->searchable()
                    ->label('Kontak Person'),

                Tables\Columns\TextColumn::make('phone')
                    ->label('Telepon'),

                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean()
                    ->label('Unggulan'),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Aktif'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Dibuat'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'kuliner' => 'Kuliner',
                        'kerajinan' => 'Kerajinan',
                        'fashion' => 'Fashion',
                        'pertanian' => 'Pertanian',
                        'perikanan' => 'Perikanan',
                        'lainnya' => 'Lainnya',
                    ])
                    ->label('Kategori'),

                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Unggulan'),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Aktif'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
