<?php

namespace App\Filament\Admin\Resources\FAQIpilotResource\Pages;

use App\Filament\Admin\Resources\FAQIpilotResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFAQIpilot extends EditRecord
{
    protected static string $resource = FAQIpilotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
