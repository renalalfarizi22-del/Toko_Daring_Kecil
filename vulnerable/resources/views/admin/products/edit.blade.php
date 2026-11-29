@extends('layouts.app')

@section('title', 'Edit Produk – TokoAman (Rentan)')

@section('content')
<div class="card" style="max-width: 560px; margin: 0 auto;">
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary" style="margin-bottom: 12px;">&larr; Kembali</a>
    <h2>Edit Produk #{{ $product->id }}</h2>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
        @csrf
        <label for="name">Nama Produk</label>
        <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required>

        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="3">{{ old('description', $product->description) }}</textarea>

        <label for="price">Harga (Rp)</label>
        <input id="price" type="number" name="price" min="0" value="{{ old('price', $product->price) }}" required>

        <label for="stock">Stok</label>
        <input id="stock" type="number" name="stock" min="0" value="{{ old('stock', $product->stock) }}" required>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection
