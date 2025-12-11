<?php

namespace App\Filament\Admin\Resources\FAQSantinoResource\Pages;

use App\Filament\Admin\Resources\FAQSantinoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFAQSantino extends EditRecord
{
    protected static string $resource = FAQSantinoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
