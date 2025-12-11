<?php

namespace App\Filament\Admin\Resources\MoninResource\Pages;

use App\Filament\Admin\Resources\MoninResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMonins extends ListRecords
{
    protected static string $resource = MoninResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
