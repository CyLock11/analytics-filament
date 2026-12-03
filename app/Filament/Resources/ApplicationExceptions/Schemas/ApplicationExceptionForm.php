<?php

namespace App\Filament\Resources\ApplicationExceptions\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ApplicationExceptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('exception_class')
                    ->required(),
                Textarea::make('message')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('file')
                    ->columnSpanFull(),
                TextInput::make('line')
                    ->numeric(),
                TextInput::make('route'),
                Textarea::make('url')
                    ->columnSpanFull(),
                TextInput::make('method'),
                TextInput::make('user_id')
                    ->numeric(),
                Textarea::make('context')
                    ->columnSpanFull(),
                DateTimePicker::make('occurred_at')
                    ->required(),
            ]);
    }
}
