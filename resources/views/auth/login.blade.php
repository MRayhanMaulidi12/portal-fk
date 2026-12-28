@extends('layouts.app')

@section('title', 'Masuk - Portal Fakultas Kedokteran')

@section('content')
    <main class="auth-page">
        <div class="card">
            <div class="brand">Fakultas Kedokteran</div>
            <h1>Masuk ke Panel Admin</h1>
            <p class="muted">Gunakan akun terdaftar untuk mengelola konten portal.</p>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" novalidate>
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        autofocus
                        required
                        class="@error('email') input-error @enderror"
                    >
                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Kata sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        required
                        class="@error('password') input-error @enderror"
                    >
                    @error('password')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <label class="checkbox">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                    Ingat saya di perangkat ini
                </label>

                <button type="submit" class="btn">Masuk</button>
            </form>

            <p class="back"><a href="{{ url('/') }}">&larr; Kembali ke beranda</a></p>
        </div>
    </main>
@endsection
