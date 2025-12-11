<?php

namespace App\Filament\Admin\Resources\CompanysProspectusResource\Pages;

use App\Filament\Admin\Resources\CompanysProspectusResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCompanysProspectus extends EditRecord
{
    protected static string $resource = CompanysProspectusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
