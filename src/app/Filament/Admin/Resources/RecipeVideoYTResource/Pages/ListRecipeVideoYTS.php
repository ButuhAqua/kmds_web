<?php

namespace App\Filament\Admin\Resources\RecipeVideoYTResource\Pages;

use App\Filament\Admin\Resources\RecipeVideoYTResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRecipeVideoYTS extends ListRecords
{
    protected static string $resource = RecipeVideoYTResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
