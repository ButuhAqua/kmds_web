<?php

namespace App\Filament\Admin\Resources\SauceResource\Pages;

use App\Filament\Admin\Resources\SauceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSauce extends EditRecord
{
    protected static string $resource = SauceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
