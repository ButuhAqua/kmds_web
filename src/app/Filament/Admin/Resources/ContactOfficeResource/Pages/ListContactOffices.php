<?php

namespace App\Filament\Admin\Resources\ContactOfficeResource\Pages;

use App\Filament\Admin\Resources\ContactOfficeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListContactOffices extends ListRecords
{
    protected static string $resource = ContactOfficeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
