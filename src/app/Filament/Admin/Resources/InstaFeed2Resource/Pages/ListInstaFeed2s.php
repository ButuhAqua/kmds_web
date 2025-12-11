<?php

namespace App\Filament\Admin\Resources\InstaFeed2Resource\Pages;

use App\Filament\Admin\Resources\InstaFeed2Resource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInstaFeed2s extends ListRecords
{
    protected static string $resource = InstaFeed2Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
