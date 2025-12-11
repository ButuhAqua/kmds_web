<?php

namespace App\Filament\Admin\Resources\SubProductResource\Pages;

use App\Filament\Admin\Resources\SubProductResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSubProduct extends EditRecord
{
    protected static string $resource = SubProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
