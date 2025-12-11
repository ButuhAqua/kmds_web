<?php

namespace App\Filament\Admin\Resources\SizesNonCreamerResource\Pages;

use App\Filament\Admin\Resources\SizesNonCreamerResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSizesNonCreamers extends ListRecords
{
    protected static string $resource = SizesNonCreamerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
