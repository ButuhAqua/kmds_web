<?php

namespace App\Filament\Admin\Resources\RecipeVideoResource\Pages;

use App\Filament\Admin\Resources\RecipeVideoResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRecipeVideos extends ListRecords
{
    protected static string $resource = RecipeVideoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
