<?php

namespace App\Filament\Admin\Resources\MoninResource\Pages;

use App\Filament\Admin\Resources\MoninResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMonin extends EditRecord
{
    protected static string $resource = MoninResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
