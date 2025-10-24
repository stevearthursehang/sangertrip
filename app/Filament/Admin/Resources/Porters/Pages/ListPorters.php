<?php

namespace App\Filament\Admin\Resources\Porters\Pages;

use App\Filament\Admin\Resources\Porters\PorterResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPorters extends ListRecords
{
    protected static string $resource = PorterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
