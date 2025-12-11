<?php

namespace App\Filament\Admin\Resources\Lavazza2Resource\Pages;

use App\Filament\Admin\Resources\Lavazza2Resource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLavazza2s extends ListRecords
{
    protected static string $resource = Lavazza2Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
