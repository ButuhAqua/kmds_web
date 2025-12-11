<?php

namespace App\Filament\Admin\Resources\FruitmixResource\Pages;

use App\Filament\Admin\Resources\FruitmixResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFruitmixes extends ListRecords
{
    protected static string $resource = FruitmixResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
