<?php

namespace App\Filament\Admin\Resources\NoncreamerResource\Pages;

use App\Filament\Admin\Resources\NoncreamerResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditNoncreamer extends EditRecord
{
    protected static string $resource = NoncreamerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
