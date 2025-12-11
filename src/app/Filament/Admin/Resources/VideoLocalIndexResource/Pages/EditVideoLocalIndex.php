<?php

namespace App\Filament\Admin\Resources\VideoLocalIndexResource\Pages;

use App\Filament\Admin\Resources\VideoLocalIndexResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditVideoLocalIndex extends EditRecord
{
    protected static string $resource = VideoLocalIndexResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
