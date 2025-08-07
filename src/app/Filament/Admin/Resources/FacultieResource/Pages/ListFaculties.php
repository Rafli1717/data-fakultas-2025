<?php

namespace App\Filament\Admin\Resources\FacultieResource\Pages;

use App\Filament\Admin\Resources\FacultieResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFaculties extends ListRecords
{
    protected static string $resource = FacultieResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
