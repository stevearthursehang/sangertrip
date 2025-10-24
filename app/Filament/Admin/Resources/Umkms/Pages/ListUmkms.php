<?php

namespace App\Filament\Admin\Resources\Umkms\Pages;

use App\Filament\Admin\Resources\Umkms\UmkmResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUmkms extends ListRecords
{
    protected static string $resource = UmkmResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
