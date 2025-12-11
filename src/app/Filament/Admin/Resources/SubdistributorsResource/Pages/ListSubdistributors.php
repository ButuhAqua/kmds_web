<?php

namespace App\Filament\Admin\Resources\SubdistributorsResource\Pages;

use App\Filament\Admin\Resources\SubdistributorsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSubdistributors extends ListRecords
{
    protected static string $resource = SubdistributorsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
