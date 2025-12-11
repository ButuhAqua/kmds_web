<?php

namespace App\Filament\Admin\Resources\LinkYTRecipeIndexResource\Pages;

use App\Filament\Admin\Resources\LinkYTRecipeIndexResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLinkYTRecipeIndex extends EditRecord
{
    protected static string $resource = LinkYTRecipeIndexResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
