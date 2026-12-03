<?php

namespace App\Filament\Resources\Analytics\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AnalyticsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('event_key')
                    ->label('Evento')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('product.name')
                    ->label('Producto')
                    ->placeholder('—')
                    ->searchable(),

                TextColumn::make('user.name')
                    ->label('Usuario')
                    ->placeholder('Anónimo')
                    ->searchable(),

                TextColumn::make('order.id')
                    ->label('Pedido')
                    ->placeholder('—')
                    ->sortable(),

                TextColumn::make('session_id')
                    ->label('Sesión (resumida)')
                    ->limit(12)
                    ->toggleable(),

                TextColumn::make('properties')
                    ->label('Detalles')
                    ->formatStateUsing(
                        fn ($state): string => json_encode(
                            $state,
                            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                        ) ?: '—'
                    )
                    ->limit(100)
                    ->wrap(),

                TextColumn::make('occurred_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('event_key')
                    ->label('Tipo de evento')
                    ->options([
                        'catalog_viewed' => 'Catálogo visitado',
                        'product_impression' => 'Producto mostrado',
                        'product_viewed' => 'Producto visto',
                        'product_added_to_cart' => 'Añadido al carrito',
                        'cart_viewed' => 'Carrito visitado',
                        'checkout_started' => 'Checkout iniciado',
                        'product_purchased' => 'Producto comprado',
                        'order_placed' => 'Pedido realizado',
                    ]),
            ])
            ->defaultSort('occurred_at', 'desc')
            ->recordActions([])
            ->toolbarActions([]);
    }
}