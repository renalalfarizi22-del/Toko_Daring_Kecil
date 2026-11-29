@extends('layouts.app')

@section('title', 'Login – TokoAman (Aman)')

@section('content')
<div class="card card-narrow">
    <h2>Login Pelanggan / Admin</h2>

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf
        <label for="username">Username</label>
        <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus>

        <label for="password">Password</label>
        <div class="password-field">
            <input id="password" type="password" name="password" required>
            <button type="button" class="btn btn-secondary btn-toggle-password" data-toggle-password="password" aria-pressed="false">Lihat</button>
        </div>

        <button type="submit" class="btn btn-primary">Login</button>
    </form>

    <p class="text-helper">
        Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
    </p>
</div>
@endsection
