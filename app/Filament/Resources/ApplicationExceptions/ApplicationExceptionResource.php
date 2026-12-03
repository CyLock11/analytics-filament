<?php

namespace App\Filament\Resources\ApplicationExceptions;

use App\Filament\Resources\ApplicationExceptions\Pages\CreateApplicationException;
use App\Filament\Resources\ApplicationExceptions\Pages\EditApplicationException;
use App\Filament\Resources\ApplicationExceptions\Pages\ListApplicationExceptions;
use App\Filament\Resources\ApplicationExceptions\Schemas\ApplicationExceptionForm;
use App\Filament\Resources\ApplicationExceptions\Tables\ApplicationExceptionsTable;
use App\Models\ApplicationException;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ApplicationExceptionResource extends Resource
{
    protected static ?string $model = ApplicationException::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ApplicationExceptionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ApplicationExceptionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListApplicationExceptions::route('/'),
            'create' => CreateApplicationException::route('/create'),
            'edit' => EditApplicationException::route('/{record}/edit'),
        ];
    }
}
