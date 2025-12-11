<?php

namespace App\Filament\Admin\Resources\SliderIndexResource\Pages;

use App\Filament\Admin\Resources\SliderIndexResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSliderIndices extends ListRecords
{
    protected static string $resource = SliderIndexResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
