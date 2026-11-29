@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $order->id . ' – TokoAman (Rentan)')

@section('content')
<div class="card">
    <a href="{{ route('orders.index') }}" class="btn btn-secondary" style="margin-bottom: 12px;">&larr; Daftar Pesanan</a>
    <h2>Detail Pesanan #{{ $order->id }}</h2>
    <p><strong>Pemilik Pesanan:</strong> {{ $order->user?->username }} (User ID: {{ $order->user_id }})</p>
    <p><strong>Produk:</strong> {{ $order->product?->name }}</p>
    <p><strong>Jumlah:</strong> {{ $order->quantity }}</p>
    <p><strong>Status:</strong> {{ $order->status }}</p>
    <p><strong>Alamat Pengiriman:</strong> {{ $order->shipping_address_enc }}</p>
    <p><strong>Catatan Pesanan:</strong></p>
    {{-- Celah Syarat 9 (sengaja): render note tanpa escaping untuk uji XSS --}}
    <div class="card" style="background: #f8fafc;">{!! $order->note !!}</div>

    <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-secondary">Edit Pesanan</a>
    <form action="{{ route('orders.destroy', $order->id) }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit" class="btn btn-danger">Batalkan Pesanan</button>
    </form>
</div>
@endsection
