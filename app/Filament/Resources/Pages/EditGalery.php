<?php

namespace App\Filament\Auxiliary\Resources\Resources\Pages;

use App\Filament\Auxiliary\Resources\Resources\GaleryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGalery extends EditRecord
{
    protected static string $resource = GaleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
