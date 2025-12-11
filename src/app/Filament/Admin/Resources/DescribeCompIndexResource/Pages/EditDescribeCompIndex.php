<?php

namespace App\Filament\Admin\Resources\DescribeCompIndexResource\Pages;

use App\Filament\Admin\Resources\DescribeCompIndexResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDescribeCompIndex extends EditRecord
{
    protected static string $resource = DescribeCompIndexResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
