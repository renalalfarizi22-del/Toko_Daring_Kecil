@extends('layouts.app')

@section('title', 'Daftar Akun – TokoAman (Rentan)')

@section('content')
<div class="card" style="max-width: 460px; margin: 0 auto;">
    <h2>Registrasi Akun</h2>

    <form action="{{ route('register.submit') }}" method="POST">
        @csrf
        <label for="username">Username</label>
        <input id="username" type="text" name="username" value="{{ old('username') }}" required>

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Password (minimal 8 karakter)</label>
        <div class="password-field">
            <input id="password" type="password" name="password" required>
            <button type="button" class="btn btn-secondary btn-toggle-password" data-toggle-password="password" aria-pressed="false">Lihat</button>
        </div>

        <label for="password_confirmation">Konfirmasi Password</label>
        <div class="password-field">
            <input id="password_confirmation" type="password" name="password_confirmation" required>
            <button type="button" class="btn btn-secondary btn-toggle-password" data-toggle-password="password_confirmation" aria-pressed="false">Lihat</button>
        </div>

        <button type="submit" class="btn btn-primary">Daftar</button>
    </form>
</div>
@endsection
