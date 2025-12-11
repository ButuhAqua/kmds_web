<?php

namespace App\Filament\Admin\Resources\IPilotResource\Pages;

use App\Filament\Admin\Resources\IPilotResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListIPilots extends ListRecords
{
    protected static string $resource = IPilotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
