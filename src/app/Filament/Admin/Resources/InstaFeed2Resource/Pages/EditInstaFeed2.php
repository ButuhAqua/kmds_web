<?php

namespace App\Filament\Admin\Resources\InstaFeed2Resource\Pages;

use App\Filament\Admin\Resources\InstaFeed2Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInstaFeed2 extends EditRecord
{
    protected static string $resource = InstaFeed2Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
