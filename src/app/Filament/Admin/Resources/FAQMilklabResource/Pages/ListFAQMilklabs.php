<?php

namespace App\Filament\Admin\Resources\FAQMilklabResource\Pages;

use App\Filament\Admin\Resources\FAQMilklabResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFAQMilklabs extends ListRecords
{
    protected static string $resource = FAQMilklabResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
