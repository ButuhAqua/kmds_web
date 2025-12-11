<?php

namespace App\Filament\Admin\Resources\AnnualReportResource\Pages;

use App\Filament\Admin\Resources\AnnualReportResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAnnualReport extends EditRecord
{
    protected static string $resource = AnnualReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
