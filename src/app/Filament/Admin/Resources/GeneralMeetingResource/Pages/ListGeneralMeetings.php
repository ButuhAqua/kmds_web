<?php

namespace App\Filament\Admin\Resources\GeneralMeetingResource\Pages;

use App\Filament\Admin\Resources\GeneralMeetingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGeneralMeetings extends ListRecords
{
    protected static string $resource = GeneralMeetingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
