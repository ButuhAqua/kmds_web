<?php

namespace App\Filament\Admin\Resources\FAQStrawmeResource\Pages;

use App\Filament\Admin\Resources\FAQStrawmeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFAQStrawme extends EditRecord
{
    protected static string $resource = FAQStrawmeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
