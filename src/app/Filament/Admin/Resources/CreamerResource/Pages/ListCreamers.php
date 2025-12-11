<?php

namespace App\Filament\Admin\Resources\CreamerResource\Pages;

use App\Filament\Admin\Resources\CreamerResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCreamers extends ListRecords
{
    protected static string $resource = CreamerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
