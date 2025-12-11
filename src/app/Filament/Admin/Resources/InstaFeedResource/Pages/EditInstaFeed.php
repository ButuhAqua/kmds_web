<?php

namespace App\Filament\Admin\Resources\InstaFeedResource\Pages;

use App\Filament\Admin\Resources\InstaFeedResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInstaFeed extends EditRecord
{
    protected static string $resource = InstaFeedResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
