<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Tienda')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <header class="site-header">
        <div class="container nav">
            <a class="brand" href="{{ route('products.index') }}">Tienda</a>
            <nav class="nav-links" aria-label="Navegación principal">
                <a href="{{ route('products.index') }}">Productos</a>

                @auth
                <a href="{{ route('cart.index') }}">Carrito</a>
                <a href="{{ route('profile.edit') }}">Mi cuenta</a>
                <a href="{{ route('orders.index') }}">Mis pedidos</a>
                @else
                <a href="{{ route('login') }}">Iniciar sesión</a>
                <a href="{{ route('register') }}">Crear cuenta</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">Tienda online</div>
    </footer>
</body>

</html>