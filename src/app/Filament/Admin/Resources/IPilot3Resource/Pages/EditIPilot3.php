<?php

namespace App\Filament\Admin\Resources\IPilot3Resource\Pages;

use App\Filament\Admin\Resources\IPilot3Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIPilot3 extends EditRecord
{
    protected static string $resource = IPilot3Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
