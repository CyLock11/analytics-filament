<?php

namespace App\Filament\Resources\ApplicationExceptions\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ApplicationExceptionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('exception_class')
                    ->label('Tipo')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('message')
                    ->label('Mensaje')
                    ->searchable()
                    ->limit(120)
                    ->wrap(),

                TextColumn::make('file')
                    ->label('Archivo')
                    ->limit(60)
                    ->toggleable(),

                TextColumn::make('line')
                    ->label('Línea')
                    ->sortable(),

                TextColumn::make('route')
                    ->label('Ruta')
                    ->placeholder('—')
                    ->searchable(),

                TextColumn::make('url')
                    ->label('URL')
                    ->limit(50)
                    ->toggleable(),

                TextColumn::make('method')
                    ->label('Método'),

                TextColumn::make('user_id')
                    ->label('Usuario')
                    ->placeholder('Anónimo')
                    ->toggleable(),

                TextColumn::make('occurred_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
            ])
            ->defaultSort('occurred_at', 'desc')
            ->recordActions([])
            ->toolbarActions([]);
    }
}