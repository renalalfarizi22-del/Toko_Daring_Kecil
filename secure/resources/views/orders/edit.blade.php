@extends('layouts.app')

@section('title', 'Edit Pesanan #' . $order->id . ' – TokoAman (Aman)')

@section('content')
<div class="card card-form">
    <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-back">&larr; Daftar Pesanan</a>
    <h2>Edit Pesanan #{{ $order->id }}</h2>
    <p><strong>Produk:</strong> {{ $order->product?->name }}</p>

    <form action="{{ route('orders.update', $order->id) }}" method="POST">
        @csrf
        <label for="quantity">Jumlah</label>
        <input id="quantity" type="number" name="quantity" min="1" value="{{ old('quantity', $order->quantity) }}" required>

        <label for="shipping_address">Alamat Pengiriman</label>
        <textarea id="shipping_address" name="shipping_address" rows="3" required>{{ old('shipping_address', $decryptedAddress) }}</textarea>

        <label for="note">Catatan Pesanan</label>
        <textarea id="note" name="note" rows="3">{{ old('note', $order->note) }}</textarea>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection
