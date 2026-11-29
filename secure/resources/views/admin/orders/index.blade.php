@extends('layouts.app')

@section('title', 'Admin Pesanan – TokoAman (Aman)')

@section('content')
<div class="card">
    <h2>Kelola Semua Pesanan (Admin)</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Pelanggan</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Alamat Pengiriman</th>
                <th>Catatan</th>
                <th>Status</th>
                <th>Ubah Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td>
                        @if (Route::has('orders.show'))
                            <a href="{{ route('orders.show', $order->id) }}">#{{ $order->id }}</a>
                        @else
                            #{{ $order->id }}
                        @endif
                    </td>
                    <td>{{ $order->user?->username }}</td>
                    <td>{{ $order->product?->name }}</td>
                    <td>{{ $order->quantity }}</td>
                    <td>{{ $order->decrypted_address }}</td>
                    <td>{{ $order->note }}</td>
                    <td>{{ $order->status }}</td>
                    <td>
                        <form action="{{ route('admin.orders.update') }}" method="POST" class="status-form">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <select name="status" class="status-select">
                                @foreach (['baru', 'diproses', 'dikirim', 'selesai', 'dibatalkan'] as $st)
                                    <option value="{{ $st }}" @selected($order->status === $st)>{{ $st }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
