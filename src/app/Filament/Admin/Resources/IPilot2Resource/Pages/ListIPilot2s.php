<?php

namespace App\Filament\Admin\Resources\IPilot2Resource\Pages;

use App\Filament\Admin\Resources\IPilot2Resource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListIPilot2s extends ListRecords
{
    protected static string $resource = IPilot2Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
