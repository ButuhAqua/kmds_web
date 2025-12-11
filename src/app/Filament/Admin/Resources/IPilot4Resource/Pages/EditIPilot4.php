<?php

namespace App\Filament\Admin\Resources\IPilot4Resource\Pages;

use App\Filament\Admin\Resources\IPilot4Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIPilot4 extends EditRecord
{
    protected static string $resource = IPilot4Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
