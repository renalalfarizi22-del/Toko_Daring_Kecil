@extends('layouts.app')

@section('title', 'Katalog Produk – TokoAman (Rentan)')

@section('content')
<div class="card">
    <h2>Katalog Produk</h2>
    <form action="{{ route('products.index') }}" method="GET" style="display: flex; gap: 10px; align-items: center;">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau deskripsi produk..." style="margin: 0; flex: 1;">
        <button type="submit" class="btn btn-primary">Cari</button>
        @if ($q !== '')
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>
</div>

<div class="card">
    @if (empty($products))
        <p>Tidak ada produk yang cocok dengan pencarian "{{ $q }}".</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                            <strong>{{ $product->name }}</strong>
                            @if (!empty($product->description))
                                <div style="font-size: 13px; color: #64748b;">{{ $product->description }}</div>
                            @endif
                        </td>
                        <td>Rp {{ number_format((int) $product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-secondary">Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
