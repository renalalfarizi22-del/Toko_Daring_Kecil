<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TokoAman (Versi Aman)')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/password-toggle.js') }}" defer></script>
</head>
<body>
<header>
    <div>
        <a href="{{ route('home') }}"><strong>TokoAman</strong></a>
        <span class="badge-secure">VERSI AMAN</span>
        @if (Route::has('products.index'))
            <a href="{{ route('products.index') }}" class="nav-first">Katalog Produk</a>
        @endif
        @if (Route::has('orders.index') && auth()->check())
            <a href="{{ route('orders.index') }}">Pesanan Saya</a>
        @endif
        @if (Route::has('admin.products.index') && auth()->check() && auth()->user()->role === 'admin')
            <a href="{{ route('admin.products.index') }}">Admin Produk</a>
        @endif
        @if (Route::has('admin.orders.index') && auth()->check() && auth()->user()->role === 'admin')
            <a href="{{ route('admin.orders.index') }}">Admin Pesanan</a>
        @endif
    </div>
    <div>
        @auth
            <a href="{{ route('account.profile') }}">Akun: <strong>{{ auth()->user()->username }}</strong> ({{ auth()->user()->role }})</a>
            <form action="{{ route('logout') }}" method="POST" class="form-inline">
                @csrf
                <button type="submit" class="btn btn-secondary">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Daftar</a>
        @endauth
    </div>
</header>

<main>
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
