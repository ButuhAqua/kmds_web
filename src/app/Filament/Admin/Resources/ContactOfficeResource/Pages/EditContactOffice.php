<?php

namespace App\Filament\Admin\Resources\ContactOfficeResource\Pages;

use App\Filament\Admin\Resources\ContactOfficeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditContactOffice extends EditRecord
{
    protected static string $resource = ContactOfficeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
