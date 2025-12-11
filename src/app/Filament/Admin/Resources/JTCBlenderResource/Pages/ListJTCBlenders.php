<?php

namespace App\Filament\Admin\Resources\JTCBlenderResource\Pages;

use App\Filament\Admin\Resources\JTCBlenderResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJTCBlenders extends ListRecords
{
    protected static string $resource = JTCBlenderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
