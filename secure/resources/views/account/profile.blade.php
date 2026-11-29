@extends('layouts.app')

@section('title', 'Profil Akun – TokoAman (Aman)')

@section('content')
<div class="card">
    <h2>Profil Akun Terautentikasi</h2>
    <p><strong>Username:</strong> {{ auth()->user()->username }}</p>
    <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
    <p><strong>Peran:</strong> {{ auth()->user()->role }}</p>
</div>
@endsection
