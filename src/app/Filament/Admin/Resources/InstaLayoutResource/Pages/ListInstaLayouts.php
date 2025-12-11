<?php

namespace App\Filament\Admin\Resources\InstaLayoutResource\Pages;

use App\Filament\Admin\Resources\InstaLayoutResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInstaLayouts extends ListRecords
{
    protected static string $resource = InstaLayoutResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
