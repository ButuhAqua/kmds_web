<?php

namespace App\Filament\Admin\Resources\RecipeVideoYTResource\Pages;

use App\Filament\Admin\Resources\RecipeVideoYTResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRecipeVideoYT extends EditRecord
{
    protected static string $resource = RecipeVideoYTResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
