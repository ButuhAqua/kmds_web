<?php

namespace App\Filament\Admin\Resources\GeneralMeetingResource\Pages;

use App\Filament\Admin\Resources\GeneralMeetingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGeneralMeeting extends EditRecord
{
    protected static string $resource = GeneralMeetingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
