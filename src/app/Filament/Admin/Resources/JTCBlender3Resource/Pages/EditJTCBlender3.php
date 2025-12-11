<?php

namespace App\Filament\Admin\Resources\JTCBlender3Resource\Pages;

use App\Filament\Admin\Resources\JTCBlender3Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJTCBlender3 extends EditRecord
{
    protected static string $resource = JTCBlender3Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
