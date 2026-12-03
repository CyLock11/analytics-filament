<?php

namespace App\Filament\Resources\ApplicationExceptions\Pages;

use App\Filament\Resources\ApplicationExceptions\ApplicationExceptionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateApplicationException extends CreateRecord
{
    protected static string $resource = ApplicationExceptionResource::class;
}
