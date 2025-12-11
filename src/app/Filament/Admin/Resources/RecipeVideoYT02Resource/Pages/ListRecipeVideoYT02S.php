<?php

namespace App\Filament\Admin\Resources\RecipeVideoYT02Resource\Pages;

use App\Filament\Admin\Resources\RecipeVideoYT02Resource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRecipeVideoYT02S extends ListRecords
{
    protected static string $resource = RecipeVideoYT02Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
