<?php

namespace App\Filament\Admin\Resources\Lavazza3Resource\Pages;

use App\Filament\Admin\Resources\Lavazza3Resource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLavazza3s extends ListRecords
{
    protected static string $resource = Lavazza3Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
