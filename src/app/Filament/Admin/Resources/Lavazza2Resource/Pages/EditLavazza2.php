<?php

namespace App\Filament\Admin\Resources\Lavazza2Resource\Pages;

use App\Filament\Admin\Resources\Lavazza2Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLavazza2 extends EditRecord
{
    protected static string $resource = Lavazza2Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
