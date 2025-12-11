<?php

namespace App\Filament\Admin\Resources\InfoIndexResource\Pages;

use App\Filament\Admin\Resources\InfoIndexResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInfoIndices extends ListRecords
{
    protected static string $resource = InfoIndexResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
