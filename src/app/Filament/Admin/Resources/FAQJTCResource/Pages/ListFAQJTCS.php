<?php

namespace App\Filament\Admin\Resources\FAQJTCResource\Pages;

use App\Filament\Admin\Resources\FAQJTCResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFAQJTCS extends ListRecords
{
    protected static string $resource = FAQJTCResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
