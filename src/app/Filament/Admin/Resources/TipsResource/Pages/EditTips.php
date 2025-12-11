<?php

namespace App\Filament\Admin\Resources\TipsResource\Pages;

use App\Filament\Admin\Resources\TipsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTips extends EditRecord
{
    protected static string $resource = TipsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
