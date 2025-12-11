<?php

namespace App\Filament\Admin\Resources\AnnualReportResource\Pages;

use App\Filament\Admin\Resources\AnnualReportResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAnnualReports extends ListRecords
{
    protected static string $resource = AnnualReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
