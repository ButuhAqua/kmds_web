<?php

namespace App\Filament\Admin\Resources\AvailableSizesResource\Pages;

use App\Filament\Admin\Resources\AvailableSizesResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAvailableSizes extends ListRecords
{
    protected static string $resource = AvailableSizesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
