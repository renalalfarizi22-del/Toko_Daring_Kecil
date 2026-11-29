@extends('layouts.app')

@section('title', 'Buat Pesanan – TokoAman (Rentan)')

@section('content')
<div class="card" style="max-width: 560px; margin: 0 auto;">
    <a href="{{ route('orders.index') }}" class="btn btn-secondary" style="margin-bottom: 12px;">&larr; Pesanan Saya</a>
    <h2>Buat Pesanan Baru</h2>

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf
        <label for="product_id">Produk</label>
        <select id="product_id" name="product_id" required>
            @foreach ($products as $product)
                <option value="{{ $product->id }}" @selected(old('product_id', $selectedProductId) == $product->id)>
                    {{ $product->name }} (Rp {{ number_format($product->price, 0, ',', '.') }} · Stok: {{ $product->stock }})
                </option>
            @endforeach
        </select>

        <label for="quantity">Jumlah</label>
        <input id="quantity" type="number" name="quantity" min="1" value="{{ old('quantity', 1) }}" required>

        <label for="shipping_address">Alamat Pengiriman</label>
        <textarea id="shipping_address" name="shipping_address" rows="3" required>{{ old('shipping_address') }}</textarea>

        <label for="note">Catatan Pesanan (teks bebas)</label>
        <textarea id="note" name="note" rows="3">{{ old('note') }}</textarea>

        <button type="submit" class="btn btn-primary">Kirim Pesanan</button>
    </form>
</div>
@endsection
