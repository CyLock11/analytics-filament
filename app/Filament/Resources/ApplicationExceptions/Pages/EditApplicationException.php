<?php

namespace App\Filament\Resources\ApplicationExceptions\Pages;

use App\Filament\Resources\ApplicationExceptions\ApplicationExceptionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditApplicationException extends EditRecord
{
    protected static string $resource = ApplicationExceptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
