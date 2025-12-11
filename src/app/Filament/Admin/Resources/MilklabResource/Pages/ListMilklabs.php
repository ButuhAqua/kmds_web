<?php

namespace App\Filament\Admin\Resources\MilklabResource\Pages;

use App\Filament\Admin\Resources\MilklabResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMilklabs extends ListRecords
{
    protected static string $resource = MilklabResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
