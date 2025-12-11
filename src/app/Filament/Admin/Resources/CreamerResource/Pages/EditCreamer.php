<?php

namespace App\Filament\Admin\Resources\CreamerResource\Pages;

use App\Filament\Admin\Resources\CreamerResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCreamer extends EditRecord
{
    protected static string $resource = CreamerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
