@extends('layouts.store')

@section('title', 'Mis pedidos | Tienda')

@section('content')
    <p class="eyebrow">Tu cuenta</p>
    <h1>Mis pedidos</h1>

    @if (session('status'))
        <p class="status-message">{{ session('status') }}</p>
    @endif

    @forelse ($orders as $order)
        @php
            $statusLabels = [
                'pending' => 'Pendiente',
                'processing' => 'En preparación',
                'shipped' => 'Enviado',
                'delivered' => 'Entregado',
                'cancelled' => 'Cancelado',
            ];
        @endphp

        <article class="order-card">
            <div class="order-card-header">
                <div>
                    <p class="eyebrow">Pedido #{{ $order->id }}</p>
                    <p class="muted">Fecha: {{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>

                <span class="status-badge status-{{ $order->shipping_status }}">
                    {{ $statusLabels[$order->shipping_status] ?? $order->shipping_status }}
                </span>
            </div>

            <p>{{ $order->items->sum('quantity') }} artículo(s)</p>
            <p class="price">{{ number_format((float) $order->total, 2, ',', '.') }} €</p>

            <a class="button" href="{{ route('orders.show', $order->id) }}">
                Ver pedido
            </a>
        </article>
    @empty
        <section class="empty-cart">
            <h2>Aún no tienes pedidos</h2>
            <p class="muted">Cuando completes una compra, aparecerá aquí.</p>
            <a class="button" href="{{ route('products.index') }}">Ver productos</a>
        </section>
    @endforelse

    <div class="pagination">{{ $orders->links() }}</div>
@endsection