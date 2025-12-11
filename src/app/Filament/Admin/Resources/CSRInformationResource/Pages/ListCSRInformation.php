<?php

namespace App\Filament\Admin\Resources\CSRInformationResource\Pages;

use App\Filament\Admin\Resources\CSRInformationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCSRInformation extends ListRecords
{
    protected static string $resource = CSRInformationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
