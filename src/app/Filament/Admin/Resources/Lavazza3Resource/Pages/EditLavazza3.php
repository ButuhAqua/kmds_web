<?php

namespace App\Filament\Admin\Resources\Lavazza3Resource\Pages;

use App\Filament\Admin\Resources\Lavazza3Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLavazza3 extends EditRecord
{
    protected static string $resource = Lavazza3Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
