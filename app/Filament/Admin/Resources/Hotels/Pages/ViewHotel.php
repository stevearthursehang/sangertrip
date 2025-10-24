<?php

namespace App\Filament\Admin\Resources\Hotels\Pages;

use App\Filament\Admin\Resources\Hotels\HotelResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewHotel extends ViewRecord
{
    protected static string $resource = HotelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
