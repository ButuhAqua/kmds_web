<?php

namespace App\Filament\Admin\Resources\NewsIndexResource\Pages;

use App\Filament\Admin\Resources\NewsIndexResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListNewsIndices extends ListRecords
{
    protected static string $resource = NewsIndexResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
