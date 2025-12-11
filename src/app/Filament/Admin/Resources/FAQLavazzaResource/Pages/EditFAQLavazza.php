<?php

namespace App\Filament\Admin\Resources\FAQLavazzaResource\Pages;

use App\Filament\Admin\Resources\FAQLavazzaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFAQLavazza extends EditRecord
{
    protected static string $resource = FAQLavazzaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
