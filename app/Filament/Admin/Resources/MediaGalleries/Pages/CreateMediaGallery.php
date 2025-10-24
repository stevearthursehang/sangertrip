<?php

namespace App\Filament\Admin\Resources\MediaGalleries\Pages;

use App\Filament\Admin\Resources\MediaGalleries\MediaGalleryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMediaGallery extends CreateRecord
{
    protected static string $resource = MediaGalleryResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['admin_id'] = auth()->id();

        return $data;
    }
}
