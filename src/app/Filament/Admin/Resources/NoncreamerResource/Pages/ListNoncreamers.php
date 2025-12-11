<?php

namespace App\Filament\Admin\Resources\NoncreamerResource\Pages;

use App\Filament\Admin\Resources\NoncreamerResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListNoncreamers extends ListRecords
{
    protected static string $resource = NoncreamerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
