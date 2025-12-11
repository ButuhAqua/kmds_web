<?php

namespace App\Filament\Admin\Resources\LavazzaResource\Pages;

use App\Filament\Admin\Resources\LavazzaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLavazza extends EditRecord
{
    protected static string $resource = LavazzaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
