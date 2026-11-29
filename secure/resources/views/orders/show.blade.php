@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $order->id . ' – TokoAman (Aman)')

@section('content')
<div class="card">
    <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-back">&larr; Daftar Pesanan</a>
    <h2>Detail Pesanan #{{ $order->id }}</h2>
    <p><strong>Pemilik Pesanan:</strong> {{ $order->user?->username }} (User ID: {{ $order->user_id }})</p>
    <p><strong>Produk:</strong> {{ $order->product?->name }}</p>
    <p><strong>Jumlah:</strong> {{ $order->quantity }}</p>
    <p><strong>Status:</strong> {{ $order->status }}</p>
    <p><strong>Alamat Pengiriman:</strong> {{ $decryptedAddress }}</p>
    <p><strong>Catatan Pesanan:</strong></p>
    <div class="card card-note">{{ $order->note }}</div>

    @if (auth()->id() === $order->user_id)
        <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-secondary">Edit Pesanan</a>
        <form action="{{ route('orders.destroy', $order->id) }}" method="POST" class="form-inline">
            @csrf
            <button type="submit" class="btn btn-danger">Batalkan Pesanan</button>
        </form>
    @endif
</div>
@endsection
