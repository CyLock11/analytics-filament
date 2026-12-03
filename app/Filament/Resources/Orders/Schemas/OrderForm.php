<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('shipping_status')
                ->label('Estado del envío')
                ->options([
                    'pending' => 'Pendiente',
                    'processing' => 'En preparación',
                    'shipped' => 'Enviado',
                    'delivered' => 'Entregado',
                    'cancelled' => 'Cancelado',
                ])
                ->required(),

            TextInput::make('tracking_number')
                ->label('Número de seguimiento')
                ->maxLength(255)
                ->nullable(),
        ]);
    }
}