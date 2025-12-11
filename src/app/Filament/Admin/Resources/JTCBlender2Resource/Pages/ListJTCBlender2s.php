<?php

namespace App\Filament\Admin\Resources\JTCBlender2Resource\Pages;

use App\Filament\Admin\Resources\JTCBlender2Resource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJTCBlender2s extends ListRecords
{
    protected static string $resource = JTCBlender2Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
