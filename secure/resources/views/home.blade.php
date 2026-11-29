@extends('layouts.app')

@section('title', 'Beranda – TokoAman (Aman)')

@section('content')
<div class="card">
    <h2>Selamat Datang di TokoAman (Versi Aman)</h2>
    <p>Autentikasi, penyimpanan password (`bcrypt`), enkripsi alamat (`AES-256-GCM`), dan hardening cookie sesi aktif.</p>
    @auth
        <p>Anda masuk sebagai <strong>{{ auth()->user()->username }}</strong> ({{ auth()->user()->role }}).</p>
        <a href="{{ route('account.profile') }}" class="btn btn-primary">Lihat Profil Akun</a>
    @else
        <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
        <a href="{{ route('register') }}" class="btn btn-secondary">Daftar Akun Baru</a>
    @endauth
</div>
@endsection
