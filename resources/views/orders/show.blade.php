@extends('layouts.store')

@section('title', 'Pedido #' . $order->id . ' | Tienda')

@section('content')
    @php
        $statusLabels = [
            'pending' => 'Pendiente',
            'processing' => 'En preparación',
            'shipped' => 'Enviado',
            'delivered' => 'Entregado',
            'cancelled' => 'Cancelado',
        ];
    @endphp

    <p class="eyebrow">
        <a href="{{ route('orders.index') }}">Mis pedidos</a> / Pedido #{{ $order->id }}
    </p>
    <h1>Pedido #{{ $order->id }}</h1>

    @if (session('status'))
        <p class="status-message">{{ session('status') }}</p>
    @endif

    <div class="order-detail-layout">
        <section class="order-card">
            <div class="order-card-header">
                <div>
                    <h2>Estado del envío</h2>
                    <p class="muted">Creado el {{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>

                <span class="status-badge status-{{ $order->shipping_status }}">
                    {{ $statusLabels[$order->shipping_status] ?? $order->shipping_status }}
                </span>
            </div>

            @if ($order->tracking_number)
                <p><strong>Número de seguimiento:</strong> {{ $order->tracking_number }}</p>
            @endif

            <h2>Productos</h2>

            <ul class="order-items">
                @foreach ($order->items as $item)
                    <li>
                        <span>{{ $item->quantity }} × {{ $item->product_name }}</span>
                        <strong>
                            {{ number_format((float) $item->unit_price * $item->quantity, 2, ',', '.') }} €
                        </strong>
                    </li>
                @endforeach
            </ul>

            <p class="order-total">
                <span>Total</span>
                <strong>{{ number_format((float) $order->total, 2, ',', '.') }} €</strong>
            </p>
        </section>

        <aside class="cart-summary">
            <h2>Dirección de entrega</h2>
            <p>
                {{ $order->shipping_name }}<br>
                {{ $order->shipping_address }}<br>
                {{ $order->shipping_postal_code }} {{ $order->shipping_city }}<br>
                {{ $order->shipping_country }}
            </p>
            <p class="muted">{{ $order->shipping_email }}</p>
        </aside>
    </div>

    <p class="order-back-link">
        <a href="{{ route('orders.index') }}">Volver a mis pedidos</a>
    </p>
@endsection