<?php

namespace App\Filament\Admin\Resources\InstaLayoutResource\Pages;

use App\Filament\Admin\Resources\InstaLayoutResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInstaLayout extends EditRecord
{
    protected static string $resource = InstaLayoutResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
