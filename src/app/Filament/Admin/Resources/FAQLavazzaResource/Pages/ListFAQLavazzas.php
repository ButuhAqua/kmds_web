<?php

namespace App\Filament\Admin\Resources\FAQLavazzaResource\Pages;

use App\Filament\Admin\Resources\FAQLavazzaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFAQLavazzas extends ListRecords
{
    protected static string $resource = FAQLavazzaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
