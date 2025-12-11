<?php

namespace App\Filament\Admin\Resources\InstaFeedResource\Pages;

use App\Filament\Admin\Resources\InstaFeedResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInstaFeeds extends ListRecords
{
    protected static string $resource = InstaFeedResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
