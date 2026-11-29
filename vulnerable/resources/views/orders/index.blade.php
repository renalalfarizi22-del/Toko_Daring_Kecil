@extends('layouts.app')

@section('title', 'Pesanan Saya – TokoAman (Rentan)')

@section('content')
<div class="card" style="display: flex; justify-content: space-between; align-items: center;">
    <h2 style="margin: 0;">Pesanan Saya</h2>
    <a href="{{ route('orders.create') }}" class="btn btn-primary">+ Buat Pesanan Baru</a>
</div>

<div class="card">
    @if ($orders->isEmpty())
        <p>Belum ada pesanan.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Catatan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->product?->name }}</td>
                        <td>{{ $order->quantity }}</td>
                        {{-- Celah Syarat 9 (sengaja): unescaped Blade output --}}
                        <td>{!! $order->note !!}</td>
                        <td>{{ $order->status }}</td>
                        <td>
                            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-secondary">Detail</a>
                            <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-secondary">Edit</a>
                            <form action="{{ route('orders.destroy', $order->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-danger">Batalkan</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
