<?php

namespace App\Filament\Admin\Resources\SyrupResource\Pages;

use App\Filament\Admin\Resources\SyrupResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSyrups extends ListRecords
{
    protected static string $resource = SyrupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
