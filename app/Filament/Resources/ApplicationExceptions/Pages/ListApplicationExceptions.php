<?php

namespace App\Filament\Resources\ApplicationExceptions\Pages;

use App\Filament\Resources\ApplicationExceptions\ApplicationExceptionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListApplicationExceptions extends ListRecords
{
    protected static string $resource = ApplicationExceptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
