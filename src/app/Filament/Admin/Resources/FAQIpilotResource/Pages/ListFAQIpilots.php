<?php

namespace App\Filament\Admin\Resources\FAQIpilotResource\Pages;

use App\Filament\Admin\Resources\FAQIpilotResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFAQIpilots extends ListRecords
{
    protected static string $resource = FAQIpilotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
