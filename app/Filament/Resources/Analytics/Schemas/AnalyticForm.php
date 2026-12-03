<?php

namespace App\Filament\Resources\Analytics\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class AnalyticForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('event_key')
                    ->required(),
                TextInput::make('user_id')
                    ->numeric(),
                TextInput::make('session_id'),
                TextInput::make('product_id')
                    ->numeric(),
                TextInput::make('order_id')
                    ->numeric(),
                Textarea::make('properties')
                    ->columnSpanFull(),
                DateTimePicker::make('occurred_at')
                    ->required(),
            ]);
    }
}
