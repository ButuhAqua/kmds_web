<?php

namespace App\Filament\Admin\Resources\SliderIndexResource\Pages;

use App\Filament\Admin\Resources\SliderIndexResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSliderIndex extends EditRecord
{
    protected static string $resource = SliderIndexResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
