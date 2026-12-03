@extends('layouts.store')

@section('title', 'Tu carrito | Tienda')

@section('content')
<p class="eyebrow">Tu compra</p>
<h1>Carrito</h1>

@if (session('status'))
<p class="status-message">{{ session('status') }}</p>
@endif

@if ($errors->any())
<div class="error-message" role="alert">
    @foreach ($errors->all() as $error)
    <p>{{ $error }}</p>
    @endforeach
</div>
@endif

@if (! $cart || $cart->items->isEmpty())
<section class="empty-cart">
    <h2>Tu carrito está vacío</h2>
    <p class="muted">Cuando añadas un producto, aparecerá aquí.</p>
    <a class="button" href="{{ route('products.index') }}">Ver productos</a>
</section>
@else
<div class="cart-layout">
    <section class="cart-list" aria-label="Productos del carrito">
        @foreach ($cart->items as $item)
        <article class="cart-item">
            @if ($item->product->image_path)
            <img
                class="cart-item-image"
                src="{{ asset('storage/' . $item->product->image_path) }}"
                alt="{{ $item->product->name }}">
            @else
            <div class="cart-item-image image-placeholder">Sin imagen</div>
            @endif

            <div class="cart-item-info">
                <p class="eyebrow">{{ $item->product->category->name }}</p>
                <h2 class="product-title">{{ $item->product->name }}</h2>
                <p class="muted">
                    {{ number_format((float) $item->product->price, 2, ',', '.') }} € por unidad
                </p>

                <div class="cart-actions">
                    <form
                        class="cart-quantity-form"
                        action="{{ route('cart.update', $item->id) }}"
                        method="POST">
                        @csrf
                        @method('PATCH')

                        <label for="quantity-{{ $item->id }}">Cantidad</label>
                        <input
                            id="quantity-{{ $item->id }}"
                            type="number"
                            name="quantity"
                            min="1"
                            max="{{ $item->product->stock }}"
                            value="{{ $item->quantity }}"
                            required>
                        <button class="button" type="submit">Actualizar</button>
                    </form>

                    <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="button button-secondary" type="submit">Eliminar</button>
                    </form>
                </div>
            </div>

            <p class="cart-line-price">
                {{ number_format((float) $item->product->price * $item->quantity, 2, ',', '.') }} €
            </p>
        </article>
        @endforeach
    </section>

    <aside class="cart-summary">
        <h2>Resumen</h2>
        <p>
            <span>Subtotal</span>
            <strong>{{ number_format((float) $total, 2, ',', '.') }} €</strong>
        </p>
        <div class="cart-summary-actions">
            <a class="button" href="{{ route('checkout.create') }}">Continuar al checkout</a>
            <a class="button button-secondary" href="{{ route('products.index') }}">Seguir comprando</a>
        </div>
    </aside>
</div>
@endif
@endsection