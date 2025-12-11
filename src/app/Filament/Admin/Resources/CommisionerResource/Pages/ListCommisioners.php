<?php

namespace App\Filament\Admin\Resources\CommisionerResource\Pages;

use App\Filament\Admin\Resources\CommisionerResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCommisioners extends ListRecords
{
    protected static string $resource = CommisionerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
