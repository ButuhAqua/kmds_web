<?php

namespace App\Filament\Admin\Resources\FAQMoninResource\Pages;

use App\Filament\Admin\Resources\FAQMoninResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFAQMonins extends ListRecords
{
    protected static string $resource = FAQMoninResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
