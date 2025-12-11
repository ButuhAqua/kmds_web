<?php

namespace App\Filament\Admin\Resources\LavazzaResource\Pages;

use App\Filament\Admin\Resources\LavazzaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLavazzas extends ListRecords
{
    protected static string $resource = LavazzaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
