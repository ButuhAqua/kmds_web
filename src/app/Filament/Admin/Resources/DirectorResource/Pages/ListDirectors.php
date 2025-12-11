<?php

namespace App\Filament\Admin\Resources\DirectorResource\Pages;

use App\Filament\Admin\Resources\DirectorResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDirectors extends ListRecords
{
    protected static string $resource = DirectorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
