<?php

namespace App\Filament\Admin\Resources\FruitmixResource\Pages;

use App\Filament\Admin\Resources\FruitmixResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFruitmix extends EditRecord
{
    protected static string $resource = FruitmixResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
