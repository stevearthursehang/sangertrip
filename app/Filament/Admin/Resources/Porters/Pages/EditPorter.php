<?php

namespace App\Filament\Admin\Resources\Porters\Pages;

use App\Filament\Admin\Resources\Porters\PorterResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPorter extends EditRecord
{
    protected static string $resource = PorterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
