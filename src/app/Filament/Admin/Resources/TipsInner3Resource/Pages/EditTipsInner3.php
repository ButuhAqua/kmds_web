<?php

namespace App\Filament\Admin\Resources\TipsInner3Resource\Pages;

use App\Filament\Admin\Resources\TipsInner3Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTipsInner3 extends EditRecord
{
    protected static string $resource = TipsInner3Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
