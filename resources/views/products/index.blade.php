@extends('layouts.store')

@section('title', 'Productos | Tienda')

@section('content')
    <p class="eyebrow">Catálogo</p>
    <h1>Encuentra tu próximo favorito</h1>
    <p class="muted">Explora los productos disponibles y filtra por categoría o precio.</p>

    <form class="filters" method="GET" action="{{ route('products.index') }}">
        <label>
            Buscar
            <input
                type="search"
                name="q"
                value="{{ $filters['q'] ?? '' }}"
                placeholder="Nombre o descripción"
            >
        </label>

        <label>
            Categoría
            <select name="category">
                <option value="">Todas</option>
                @foreach ($categories as $category)
                    <option
                        value="{{ $category->slug }}"
                        @selected(($filters['category'] ?? '') === $category->slug)
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </label>

        <label>
            Precio mínimo
            <input
                type="number"
                name="min_price"
                min="0"
                step="0.01"
                value="{{ $filters['min_price'] ?? '' }}"
            >
        </label>

        <label>
            Precio máximo
            <input
                type="number"
                name="max_price"
                min="0"
                step="0.01"
                value="{{ $filters['max_price'] ?? '' }}"
            >
        </label>

        <label>
            Ordenar por
            <select name="sort">
                <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Más recientes</option>
                <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Precio: menor a mayor</option>
                <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Precio: mayor a menor</option>
            </select>
        </label>

        <div class="filter-actions">
            <button type="submit">Filtrar</button>
            <a href="{{ route('products.index') }}">Limpiar</a>
        </div>
    </form>

    @if ($products->isEmpty())
        <p class="muted">No hay productos que coincidan con esos filtros.</p>
    @else
        <section class="grid" aria-label="Lista de productos">
            @foreach ($products as $product)
                <article class="card">
                    <a href="{{ route('products.show', $product->slug) }}">
                        @if ($product->image_path)
                            <img
                                class="product-image"
                                src="{{ asset('storage/' . $product->image_path) }}"
                                alt="{{ $product->name }}"
                            >
                        @else
                            <div class="image-placeholder">Sin imagen</div>
                        @endif
                    </a>

                    <div class="card-body">
                        <p class="eyebrow">{{ $product->category->name }}</p>
                        <h2 class="product-title">
                            <a class="product-link" href="{{ route('products.show', $product->slug) }}">
                                {{ $product->name }}
                            </class=>
                        </h2>
                        <p class="muted">
                            {{ \Illuminate\Support\Str::limit($product->description ?? 'Descubre todos los detalles del producto.', 95) }}
                        </p>
                        <p class="price">{{ number_format((float) $product->price, 2, ',', '.') }} €</p>
                        <a class="button" href="{{ route('products.show', $product->slug) }}">Ver producto</a>
                    </div>
                </article>
            @endforeach
        </section>

        <div class="pagination">
            {{ $products->links() }}
        </div>
    @endif
@endsection