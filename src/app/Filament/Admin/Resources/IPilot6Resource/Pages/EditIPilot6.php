<?php

namespace App\Filament\Admin\Resources\IPilot6Resource\Pages;

use App\Filament\Admin\Resources\IPilot6Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIPilot6 extends EditRecord
{
    protected static string $resource = IPilot6Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
