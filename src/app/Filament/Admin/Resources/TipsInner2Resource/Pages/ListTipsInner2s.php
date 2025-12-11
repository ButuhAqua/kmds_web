<?php

namespace App\Filament\Admin\Resources\TipsInner2Resource\Pages;

use App\Filament\Admin\Resources\TipsInner2Resource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTipsInner2s extends ListRecords
{
    protected static string $resource = TipsInner2Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
