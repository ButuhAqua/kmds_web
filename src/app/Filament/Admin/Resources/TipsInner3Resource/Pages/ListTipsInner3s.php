<?php

namespace App\Filament\Admin\Resources\TipsInner3Resource\Pages;

use App\Filament\Admin\Resources\TipsInner3Resource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTipsInner3s extends ListRecords
{
    protected static string $resource = TipsInner3Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
