@extends('layouts.app')

@section('title', 'Masuk - Portal Fakultas Kedokteran')

@section('content')
    <div class="auth-page">
        <header class="auth-topbar">
            <div class="auth-topbar-inner">
                <a href="{{ url('/') }}" class="sidebar-brand">
                    <span class="brand-mark">
                        <span class="material-symbols-outlined" aria-hidden="true">school</span>
                    </span>
                    <span class="brand-text">
                        <span class="brand-title">Fakultas Kedokteran</span>
                        <span class="brand-subtitle">Portal Administrasi</span>
                    </span>
                </a>
                <a href="{{ url('/') }}" class="auth-back-link">
                    <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Portal Publik</span>
                </a>
            </div>
        </header>

        <main class="auth-main">
            <div class="auth-card">
                <div class="auth-heading">
                    <span class="auth-icon">
                        <span class="material-symbols-outlined" aria-hidden="true">admin_panel_settings</span>
                    </span>
                    <h1>Masuk ke Panel Admin</h1>
                    <p>Silakan masuk menggunakan akun admin atau editor fakultas.</p>
                </div>

                @if (session('status'))
                    <div class="alert alert-success" role="status">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="auth-form" novalidate>
                    @csrf

                    <div class="field">
                        <label for="email">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="nama@fk-nusantara.ac.id"
                            autocomplete="username"
                            autofocus
                            required
                            class="@error('email') input-error @enderror"
                        >
                        @error('email')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password">Kata Sandi</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            placeholder="••••••••"
                            autocomplete="current-password"
                            required
                            class="@error('password') input-error @enderror"
                        >
                        @error('password')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <label style="display:flex; align-items:center; gap:8px; font-size:14px;">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        Ingat saya di perangkat ini
                    </label>

                    <button type="submit" class="btn btn-primary btn-block">
                        <span class="material-symbols-outlined" aria-hidden="true">login</span>
                        <span>Masuk</span>
                    </button>
                </form>
            </div>
        </main>

        <footer class="auth-footer">
            © 2026 Fakultas Kedokteran. Seluruh hak cipta dilindungi.
        </footer>
    </div>
@endsection
