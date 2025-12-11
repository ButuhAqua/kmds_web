<?php

namespace App\Filament\Admin\Resources\IPilotResource\Pages;

use App\Filament\Admin\Resources\IPilotResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIPilot extends EditRecord
{
    protected static string $resource = IPilotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
