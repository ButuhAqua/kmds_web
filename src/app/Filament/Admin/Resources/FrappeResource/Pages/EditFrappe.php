<?php

namespace App\Filament\Admin\Resources\FrappeResource\Pages;

use App\Filament\Admin\Resources\FrappeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFrappe extends EditRecord
{
    protected static string $resource = FrappeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
