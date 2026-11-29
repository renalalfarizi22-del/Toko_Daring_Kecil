@extends('layouts.app')

@section('title', 'Admin Pesanan – TokoAman (Rentan)')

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
                <th>Catatan (Unescaped)</th>
                <th>Status</th>
                <th>Ubah Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td><a href="{{ route('orders.show', $order->id) }}">#{{ $order->id }}</a></td>
                    <td>{{ $order->user?->username }}</td>
                    <td>{{ $order->product?->name }}</td>
                    <td>{{ $order->quantity }}</td>
                    {{-- Celah Syarat 9 (sengaja): unescaped Blade output --}}
                    <td>{!! $order->note !!}</td>
                    <td>{{ $order->status }}</td>
                    <td>
                        <form action="{{ route('admin.orders.update') }}" method="POST" style="display: flex; gap: 6px; align-items: center;">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <select name="status" style="margin: 0; width: auto;">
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
