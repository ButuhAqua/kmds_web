<?php

namespace App\Filament\Admin\Resources\FAQMoninResource\Pages;

use App\Filament\Admin\Resources\FAQMoninResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFAQMonin extends EditRecord
{
    protected static string $resource = FAQMoninResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
