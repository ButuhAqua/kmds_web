<?php

namespace App\Filament\Admin\Resources\DescribeCompIndexResource\Pages;

use App\Filament\Admin\Resources\DescribeCompIndexResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDescribeCompIndices extends ListRecords
{
    protected static string $resource = DescribeCompIndexResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
