<?php

namespace App\Filament\Admin\Resources\FAQJTCResource\Pages;

use App\Filament\Admin\Resources\FAQJTCResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFAQJTC extends EditRecord
{
    protected static string $resource = FAQJTCResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
