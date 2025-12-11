<?php

namespace App\Filament\Admin\Resources\CSRInformationResource\Pages;

use App\Filament\Admin\Resources\CSRInformationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCSRInformation extends EditRecord
{
    protected static string $resource = CSRInformationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
