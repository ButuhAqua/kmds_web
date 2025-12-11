<?php

namespace App\Filament\Admin\Resources\LinkYTResource\Pages;

use App\Filament\Admin\Resources\LinkYTResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLinkYTS extends ListRecords
{
    protected static string $resource = LinkYTResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
