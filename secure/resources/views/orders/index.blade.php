@extends('layouts.app')

@section('title', 'Pesanan Saya – TokoAman (Aman)')

@section('content')
<div class="card card-header-row">
    <h2>Pesanan Saya</h2>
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
                        <td>{{ $order->note }}</td>
                        <td>{{ $order->status }}</td>
                        <td>
                            @if (Route::has('orders.show'))
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-secondary">Detail</a>
                            @endif
                            <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-secondary">Edit</a>
                            <form action="{{ route('orders.destroy', $order->id) }}" method="POST" class="form-inline">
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
