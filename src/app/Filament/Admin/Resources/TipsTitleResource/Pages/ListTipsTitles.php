<?php

namespace App\Filament\Admin\Resources\TipsTitleResource\Pages;

use App\Filament\Admin\Resources\TipsTitleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTipsTitles extends ListRecords
{
    protected static string $resource = TipsTitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
