<?php

namespace App\Filament\Admin\Resources\VideoLocalIndexResource\Pages;

use App\Filament\Admin\Resources\VideoLocalIndexResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListVideoLocalIndices extends ListRecords
{
    protected static string $resource = VideoLocalIndexResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
