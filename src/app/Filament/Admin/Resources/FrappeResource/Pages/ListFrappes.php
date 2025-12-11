<?php

namespace App\Filament\Admin\Resources\FrappeResource\Pages;

use App\Filament\Admin\Resources\FrappeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFrappes extends ListRecords
{
    protected static string $resource = FrappeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
