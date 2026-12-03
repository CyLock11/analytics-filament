@extends('layouts.store')

@section('title', $product->name . ' | Tienda')

@section('content')
<p class="eyebrow">
    <a href="{{ route('products.index') }}">Productos</a>
    / {{ $product->category->name }}
</p>

<section class="detail">
    <div>
        @if ($product->image_path)
        <img
            class="product-image"
            src="{{ asset('storage/' . $product->image_path) }}"
            alt="{{ $product->name }}">
        @else
        <div class="image-placeholder">Sin imagen</div>
        @endif
    </div>

    <div>
        <p class="eyebrow">{{ $product->category->name }}</p>
        <h1>{{ $product->name }}</h1>
        <p class="price">{{ number_format((float) $product->price, 2, ',', '.') }} €</p>

        @if ($product->stock > 0)
        <p class="muted">Disponible · {{ $product->stock }} en stock</p>
        @else
        <p class="muted">Agotado</p>
        @endif

        @if ($product->stock > 0)
        <form class="add-to-cart" action="{{ route('cart.add', $product->slug) }}" method="POST">
            @csrf

            <label for="quantity">
                Cantidad
                <input
                    id="quantity"
                    type="number"
                    name="quantity"
                    min="1"
                    max="{{ $product->stock }}"
                    value="{{ old('quantity', 1) }}"
                    required>
            </label>

            <button type="submit">Añadir al carrito</button>
        </form>
        @else
        <p class="muted">Este producto está agotado.</p>
        @endif

        @error('quantity')
        <p class="error-message" role="alert">{{ $message }}</p>
        @enderror

        <div class="product-description">
            {!! nl2br(e($product->description ?? 'Pronto añadiremos más información sobre este producto.')) !!}
        </div>

        <a class="button" href="{{ route('products.index') }}">Volver al catálogo</a>
    </div>
</section>
@endsection