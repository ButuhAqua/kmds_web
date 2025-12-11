<?php

namespace App\Filament\Admin\Resources\FAQMilklabResource\Pages;

use App\Filament\Admin\Resources\FAQMilklabResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFAQMilklab extends EditRecord
{
    protected static string $resource = FAQMilklabResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
