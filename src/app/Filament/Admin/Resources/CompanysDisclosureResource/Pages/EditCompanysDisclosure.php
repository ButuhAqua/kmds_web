<?php

namespace App\Filament\Admin\Resources\CompanysDisclosureResource\Pages;

use App\Filament\Admin\Resources\CompanysDisclosureResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCompanysDisclosure extends EditRecord
{
    protected static string $resource = CompanysDisclosureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
