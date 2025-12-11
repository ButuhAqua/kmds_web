<?php

namespace App\Filament\Admin\Resources\TipsInnerResource\Pages;

use App\Filament\Admin\Resources\TipsInnerResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTipsInners extends ListRecords
{
    protected static string $resource = TipsInnerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
