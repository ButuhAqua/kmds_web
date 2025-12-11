<?php

namespace App\Filament\Admin\Resources\TipsInnerResource\Pages;

use App\Filament\Admin\Resources\TipsInnerResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTipsInner extends EditRecord
{
    protected static string $resource = TipsInnerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
