<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TokoAman (Versi Rentan)')</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; margin: 0; background: #f8fafc; color: #1e293b; }
        header { background: #7f1d1d; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        header a { color: #fff; text-decoration: none; margin-right: 14px; font-weight: 500; }
        .badge-vuln { background: #fef2f2; color: #991b1b; padding: 2px 8px; border-radius: 4px; font-size: 12px; font-weight: 700; }
        main { max-width: 960px; margin: 24px auto; padding: 0 16px; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin-bottom: 16px; }
        .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; }
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 6px; border: none; cursor: pointer; font-size: 14px; text-decoration: none; }
        .btn-primary { background: #1d4ed8; color: #fff; }
        .btn-secondary { background: #e2e8f0; color: #1e293b; }
        .btn-danger { background: #dc2626; color: #fff; }
        input[type="text"], input[type="email"], input[type="password"], input[type="number"], textarea, select {
            width: 100%; box-sizing: border-box; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; margin-top: 4px; margin-bottom: 12px;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid #e2e8f0; }
        .password-field { display: flex; gap: 8px; align-items: center; margin-top: 4px; margin-bottom: 12px; }
        .password-field input { margin-top: 0; margin-bottom: 0; flex: 1; }
        .btn-toggle-password { white-space: nowrap; }
    </style>
    <script src="{{ asset('js/password-toggle.js') }}" defer></script>
</head>
<body>
<header>
    <div>
        <a href="{{ route('products.index') }}"><strong>TokoAman</strong></a>
        <span class="badge-vuln">VERSI RENTAN (127.0.0.1 ONLY)</span>
        <a href="{{ route('products.index') }}" style="margin-left: 12px;">Katalog Produk</a>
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
            <span style="margin-right: 12px;">Halo, <strong>{{ auth()->user()->username }}</strong> ({{ auth()->user()->role }})</span>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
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
            <ul style="margin: 0; padding-left: 18px;">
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
