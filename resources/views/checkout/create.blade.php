@extends('layouts.store')

@section('title', 'Finalizar compra | Tienda')

@section('content')
    @php
        $total = $cart->items->sum(
            fn ($item) => (float) $item->product->price * $item->quantity
        );
    @endphp

    <p class="eyebrow">Último paso</p>
    <h1>Datos de entrega</h1>

    @if ($errors->has('cart'))
        <p class="error-message" role="alert">{{ $errors->first('cart') }}</p>
    @endif

    <div class="checkout-layout">
        <section class="checkout-card">
            <form action="{{ route('checkout.store') }}" method="POST" class="checkout-form">
                @csrf

                <div class="form-field">
                    <label for="shipping_name">Nombre completo</label>
                    <input
                        id="shipping_name"
                        name="shipping_name"
                        value="{{ old('shipping_name', auth()->user()->name) }}"
                        autocomplete="name"
                        required
                    >
                    @error('shipping_name') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-field">
                    <label for="shipping_email">Correo electrónico</label>
                    <input
                        id="shipping_email"
                        type="email"
                        name="shipping_email"
                        value="{{ old('shipping_email', auth()->user()->email) }}"
                        autocomplete="email"
                        required
                    >
                    @error('shipping_email') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-field">
                    <label for="shipping_address">Dirección</label>
                    <input
                        id="shipping_address"
                        name="shipping_address"
                        value="{{ old('shipping_address') }}"
                        autocomplete="street-address"
                        required
                    >
                    @error('shipping_address') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-field">
                    <label for="shipping_city">Ciudad</label>
                    <input
                        id="shipping_city"
                        name="shipping_city"
                        value="{{ old('shipping_city') }}"
                        autocomplete="address-level2"
                        required
                    >
                    @error('shipping_city') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-field">
                    <label for="shipping_postal_code">Código postal</label>
                    <input
                        id="shipping_postal_code"
                        name="shipping_postal_code"
                        value="{{ old('shipping_postal_code') }}"
                        autocomplete="postal-code"
                        required
                    >
                    @error('shipping_postal_code') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-field">
                    <label for="shipping_country">País</label>
                    <input
                        id="shipping_country"
                        name="shipping_country"
                        value="{{ old('shipping_country', 'España') }}"
                        autocomplete="country-name"
                        required
                    >
                    @error('shipping_country') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <button class="button" type="submit">Confirmar pedido</button>
            </form>
        </section>

        <aside class="cart-summary">
            <h2>Tu pedido</h2>

            <ul class="checkout-items">
                @foreach ($cart->items as $item)
                    <li>
                        <span>{{ $item->quantity }} × {{ $item->product->name }}</span>
                        <strong>
                            {{ number_format((float) $item->product->price * $item->quantity, 2, ',', '.') }} €
                        </strong>
                    </li>
                @endforeach
            </ul>

            <p>
                <span>Total</span>
                <strong>{{ number_format((float) $total, 2, ',', '.') }} €</strong>
            </p>
            <p class="muted">Este proyecto registra el pedido, pero no procesa pagos reales.</p>
        </aside>
    </div>
@endsection