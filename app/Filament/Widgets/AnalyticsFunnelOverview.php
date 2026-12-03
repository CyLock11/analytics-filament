<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AnalyticsFunnelOverview extends BaseWidget
{
    protected ?string $heading = 'Embudo de compra';

    protected ?string $description = 'Recorrido de productos, desde el catálogo hasta el pedido.';

    protected function getStats(): array
    {
        $count = fn (string $event): int => Analytic::query()
            ->where('event_key', $event)
            ->count();

        $impressions = $count('product_impression');
        $views = $count('product_viewed');
        $addedToCart = $count('product_added_to_cart');
        $checkouts = $count('checkout_started');
        $purchased = $count('product_purchased');
        $orders = $count('order_placed');

        $percentage = fn (int $part, int $whole): string => $whole > 0
            ? number_format(($part / $whole) * 100, 1, ',', '.') . '%'
            : '0%';

        return [
            Stat::make('Impresiones', $impressions)
                ->description('Productos mostrados en el catálogo')
                ->color('gray'),

            Stat::make('Fichas vistas', $views)
                ->description($percentage($views, $impressions) . ' de las impresiones')
                ->color('info'),

            Stat::make('Añadidos al carrito', $addedToCart)
                ->description($percentage($addedToCart, $views) . ' de las fichas vistas')
                ->color('warning'),

            Stat::make('Checkouts iniciados', $checkouts)
                ->description('Productos presentes al iniciar checkout')
                ->color('info'),

            Stat::make('Productos comprados', $purchased)
                ->description($percentage($purchased, $addedToCart) . ' de los añadidos')
                ->color('success'),

            Stat::make('Pedidos realizados', $orders)
                ->description('Pedidos confirmados')
                ->color('success'),
        ];
    }
}