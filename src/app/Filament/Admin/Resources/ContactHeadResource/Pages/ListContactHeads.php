<?php

namespace App\Filament\Admin\Resources\ContactHeadResource\Pages;

use App\Filament\Admin\Resources\ContactHeadResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListContactHeads extends ListRecords
{
    protected static string $resource = ContactHeadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
