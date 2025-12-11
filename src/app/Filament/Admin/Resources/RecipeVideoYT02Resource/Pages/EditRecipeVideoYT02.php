<?php

namespace App\Filament\Admin\Resources\RecipeVideoYT02Resource\Pages;

use App\Filament\Admin\Resources\RecipeVideoYT02Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRecipeVideoYT02 extends EditRecord
{
    protected static string $resource = RecipeVideoYT02Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
