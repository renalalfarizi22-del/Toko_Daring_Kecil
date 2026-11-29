@extends('layouts.app')

@section('title', $product->name . ' – TokoAman (Aman)')

@section('content')
<div class="card">
    <a href="{{ route('products.index') }}" class="btn btn-secondary btn-back">&larr; Kembali ke Katalog</a>
    <h2>{{ $product->name }}</h2>
    <p>{{ $product->description ?: 'Tidak ada deskripsi.' }}</p>
    <p><strong>Harga:</strong> Rp {{ number_format($product->price, 0, ',', '.') }}</p>
    <p><strong>Stok:</strong> {{ $product->stock }}</p>

    @if (Route::has('orders.create') && auth()->check())
        <a href="{{ route('orders.create', ['product_id' => $product->id]) }}" class="btn btn-primary">Pesan Produk Ini</a>
    @elseif (! auth()->check())
        <p><a href="{{ route('login') }}">Login</a> untuk memesan produk ini.</p>
    @endif
</div>
@endsection
