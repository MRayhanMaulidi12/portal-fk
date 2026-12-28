@extends('layouts.app')

@section('title', 'Panel Admin - Portal Fakultas Kedokteran')

@section('content')
    <header class="topbar">
        <div class="topbar-inner">
            <div>
                <div class="brand-small">Fakultas Kedokteran</div>
                <strong>Panel Admin</strong>
            </div>

            <div class="user-area">
                <span>{{ auth()->user()->name }} ({{ auth()->user()->role === 'admin' ? 'Admin' : 'Editor' }})</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-small">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="page">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <section class="card card-wide">
            <div class="brand">Dasbor</div>
            <h1>Selamat datang, {{ auth()->user()->name }}</h1>
            <p class="muted">Anda masuk sebagai {{ auth()->user()->role === 'admin' ? 'Admin' : 'Editor' }}.</p>
        </section>
    </main>
@endsection
