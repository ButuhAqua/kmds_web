<?php

namespace App\Filament\Admin\Resources\IPilot5Resource\Pages;

use App\Filament\Admin\Resources\IPilot5Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIPilot5 extends EditRecord
{
    protected static string $resource = IPilot5Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
