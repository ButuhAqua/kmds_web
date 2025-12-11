<?php

namespace App\Filament\Admin\Resources\SubdistributorsResource\Pages;

use App\Filament\Admin\Resources\SubdistributorsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSubdistributors extends EditRecord
{
    protected static string $resource = SubdistributorsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
