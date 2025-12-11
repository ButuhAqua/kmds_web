<?php

namespace App\Filament\Admin\Resources\LinkYTResource\Pages;

use App\Filament\Admin\Resources\LinkYTResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLinkYT extends EditRecord
{
    protected static string $resource = LinkYTResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
