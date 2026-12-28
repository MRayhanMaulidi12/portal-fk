@extends('layouts.admin')

@section('title', 'Dashboard Admin - Portal Fakultas Kedokteran')
@section('page-title', 'Dashboard Admin')

@section('admin-content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Selamat datang, {{ auth()->user()->name }}</h2>
                <p class="muted" style="margin:4px 0 0;">
                    Anda masuk sebagai {{ auth()->user()->isAdmin() ? 'Admin' : 'Editor' }} Portal Fakultas Kedokteran.
                </p>
            </div>
        </div>

        <div class="stats-grid">
            <a href="{{ route('admin.news.index') }}" class="stat-card">
                <span class="stat-label">Berita</span>
                <span class="stat-value">{{ $stats['news'] }}</span>
                <span class="stat-desc">Kelola daftar berita</span>
            </a>

            <a href="{{ route('admin.announcements.index') }}" class="stat-card">
                <span class="stat-label">Pengumuman</span>
                <span class="stat-value">{{ $stats['announcements'] }}</span>
                <span class="stat-desc">Kelola pengumuman resmi</span>
            </a>

            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.study-programs.index') }}" class="stat-card">
                    <span class="stat-label">Program Studi</span>
                    <span class="stat-value">{{ $stats['study_programs'] }}</span>
                    <span class="stat-desc">Kelola profil program studi</span>
                </a>

                <a href="{{ route('admin.facilities.index') }}" class="stat-card">
                    <span class="stat-label">Fasilitas</span>
                    <span class="stat-value">{{ $stats['facilities'] }}</span>
                    <span class="stat-desc">Kelola galeri fasilitas</span>
                </a>

                <a href="{{ route('admin.webinars.index') }}" class="stat-card">
                    <span class="stat-label">Webinar</span>
                    <span class="stat-value">{{ $stats['webinars'] }}</span>
                    <span class="stat-desc">Jadwal dan daftar pendaftar</span>
                </a>

                <a href="{{ route('admin.users.index') }}" class="stat-card">
                    <span class="stat-label">Pengguna</span>
                    <span class="stat-value">{{ $stats['users'] }}</span>
                    <span class="stat-desc">Akun admin dan editor</span>
                </a>
            @endif
        </div>
    </section>
@endsection
