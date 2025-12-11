<?php

namespace App\Filament\Admin\Resources\CommisionerResource\Pages;

use App\Filament\Admin\Resources\CommisionerResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCommisioner extends EditRecord
{
    protected static string $resource = CommisionerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
