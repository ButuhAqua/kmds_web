<?php

namespace App\Filament\Admin\Resources\FAQBobakingResource\Pages;

use App\Filament\Admin\Resources\FAQBobakingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFAQBobakings extends ListRecords
{
    protected static string $resource = FAQBobakingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
