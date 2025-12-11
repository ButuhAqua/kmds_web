<?php

namespace App\Filament\Admin\Resources\SizesNonCreamerResource\Pages;

use App\Filament\Admin\Resources\SizesNonCreamerResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSizesNonCreamer extends EditRecord
{
    protected static string $resource = SizesNonCreamerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
