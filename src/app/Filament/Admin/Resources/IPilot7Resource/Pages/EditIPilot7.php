<?php

namespace App\Filament\Admin\Resources\IPilot7Resource\Pages;

use App\Filament\Admin\Resources\IPilot7Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIPilot7 extends EditRecord
{
    protected static string $resource = IPilot7Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
