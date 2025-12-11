<?php

namespace App\Filament\Admin\Resources\IPilot2Resource\Pages;

use App\Filament\Admin\Resources\IPilot2Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIPilot2 extends EditRecord
{
    protected static string $resource = IPilot2Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
