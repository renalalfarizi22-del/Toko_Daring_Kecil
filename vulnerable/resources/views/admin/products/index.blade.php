@extends('layouts.app')

@section('title', 'Admin Produk – TokoAman (Rentan)')

@section('content')
<div class="card">
    <h2>Tambah Produk Baru</h2>
    <form action="{{ route('admin.products.store') }}" method="POST">
        @csrf
        <label for="name">Nama Produk</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required>

        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="2">{{ old('description') }}</textarea>

        <label for="price">Harga (Rp)</label>
        <input id="price" type="number" name="price" min="0" value="{{ old('price', 0) }}" required>

        <label for="stock">Stok</label>
        <input id="stock" type="number" name="stock" min="0" value="{{ old('stock', 0) }}" required>

        <button type="submit" class="btn btn-primary">Tambah Produk</button>
    </form>
</div>

<div class="card">
    <h2>Daftar Produk (Admin)</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-secondary">Edit</a>
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Hapus produk ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
