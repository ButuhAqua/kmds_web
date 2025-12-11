<?php

namespace App\Filament\Admin\Resources\TipsResource\Pages;

use App\Filament\Admin\Resources\TipsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTips extends ListRecords
{
    protected static string $resource = TipsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
