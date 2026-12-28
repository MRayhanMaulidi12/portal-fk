@extends('layouts.app')

@section('title', $webinar->title.' - Portal Fakultas Kedokteran')

@section('content')
    <div class="public-shell">
        <header class="public-header">
            <div class="public-header-inner">
                <a href="{{ url('/') }}" class="public-brand sidebar-brand">
                    <span class="brand-mark">
                        <span class="material-symbols-outlined" aria-hidden="true">school</span>
                    </span>
                    <span class="brand-text">
                        <span class="brand-title">Fakultas Kedokteran</span>
                        <span class="brand-subtitle">Universitas Nusantara</span>
                    </span>
                </a>

                <nav class="public-nav" aria-label="Navigasi utama">
                    <a href="{{ url('/#beranda') }}">Beranda</a>
                    <a href="{{ url('/#visi-misi') }}">Visi &amp; Misi</a>
                    <a href="{{ url('/#program-studi') }}">Program Studi</a>
                    <a href="{{ url('/#fasilitas') }}">Fasilitas</a>
                    <a href="{{ url('/#berita') }}">Berita</a>
                    <a href="{{ url('/#pengumuman') }}">Pengumuman</a>
                    <a href="{{ url('/#webinar') }}">Webinar</a>
                </nav>

                <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="btn btn-gold btn-sm">
                    <span class="material-symbols-outlined" aria-hidden="true">login</span>
                    <span>{{ auth()->check() ? 'Dashboard' : 'Masuk' }}</span>
                </a>
            </div>
        </header>

        <main class="public-main">
            <section class="public-section">
                <div class="container">
                    <div class="webinar-detail-grid">
                        <div style="display:flex; flex-direction:column; gap:24px; min-width:0;">
                            <nav class="breadcrumb" aria-label="Breadcrumb">
                                <a href="{{ url('/') }}">Beranda</a>
                                <span class="material-symbols-outlined" aria-hidden="true">chevron_right</span>
                                <a href="{{ url('/#webinar') }}">Kalender Webinar</a>
                                <span class="material-symbols-outlined" aria-hidden="true">chevron_right</span>
                                <span>Detail Webinar</span>
                            </nav>

                            <header style="display:flex; flex-direction:column; gap:12px;">
                                <div class="detail-badges">
                                    <span class="badge badge-gold">Webinar Fakultas</span>
                                    @if ($deadlinePassed)
                                        <span class="badge badge-neutral">Pendaftaran Ditutup</span>
                                    @elseif ($quotaFull)
                                        <span class="badge badge-red">Kuota Penuh</span>
                                    @else
                                        <span class="badge badge-green">Sisa {{ $remaining }} dari {{ $webinar->quota }} Kursi</span>
                                    @endif
                                </div>
                                <h1 class="detail-title">{{ $webinar->title }}</h1>
                            </header>

                            <figure class="poster-frame" style="margin:0;">
                                @if ($webinar->posterUrl())
                                    <img src="{{ $webinar->posterUrl() }}" alt="Poster webinar {{ $webinar->title }}">
                                @else
                                    <div class="poster-placeholder">
                                        <span class="material-symbols-outlined" aria-hidden="true">videocam</span>
                                    </div>
                                @endif
                                <figcaption style="padding:12px 16px; font-size:13px; color:var(--text-muted); border-top:1px solid var(--outline-variant);">
                                    Poster resmi webinar {{ $webinar->title }}.
                                </figcaption>
                            </figure>

                            <div class="detail-grid detail-grid-3">
                                <div class="meta-card">
                                    <span class="meta-label">Jadwal Pelaksanaan</span>
                                    <span class="meta-value">{{ $webinar->starts_at?->locale('id')->translatedFormat('l, d M Y') }}</span>
                                    <span class="meta-sub">{{ $webinar->starts_at?->format('H:i') }} WIB</span>
                                </div>
                                <div class="meta-card">
                                    <span class="meta-label">Kuota Peserta</span>
                                    <span class="meta-value">{{ $registeredCount }} / {{ $webinar->quota }} Terdaftar</span>
                                    <span class="meta-sub">
                                        {{ $remaining > 0 ? 'Tersisa '.$remaining.' kursi' : 'Seluruh kursi sudah terisi' }}
                                    </span>
                                </div>
                                <div class="meta-card">
                                    <span class="meta-label">Batas Pendaftaran</span>
                                    <span class="meta-value">{{ $webinar->registration_deadline?->locale('id')->translatedFormat('d F Y') }}</span>
                                    <span class="meta-sub">Pukul {{ $webinar->registration_deadline?->format('H:i') }} WIB</span>
                                </div>
                            </div>

                            <div class="section-box">
                                <h2>Pembicara</h2>
                                <div style="display:flex; align-items:flex-start; gap:12px;">
                                    <span class="brand-mark" style="border-radius:9999px;">
                                        <span class="material-symbols-outlined" aria-hidden="true">person</span>
                                    </span>
                                    <div>
                                        <div style="font-size:18px; font-weight:600; line-height:26px;">{{ $webinar->speaker }}</div>
                                        <div class="muted">Pembicara Webinar Fakultas Kedokteran</div>
                                    </div>
                                </div>
                            </div>

                            <div class="section-box">
                                <h2>Deskripsi Webinar</h2>
                                <p style="margin:0; color:var(--text);">{!! nl2br(e($webinar->description)) !!}</p>
                            </div>

                            <div>
                                <a href="{{ url('/#webinar') }}" class="btn btn-outline">
                                    <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
                                    <span>Kembali ke Kalender Webinar</span>
                                </a>
                            </div>
                        </div>

                        <aside style="display:flex; flex-direction:column; gap:24px; min-width:0;">
                            @if (session('status'))
                                <div class="alert alert-success" role="status">
                                    <strong>Pendaftaran Berhasil</strong>
                                    <p style="margin:4px 0 0;">{{ session('status') }}</p>
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-error" role="alert">
                                    <strong>Pendaftaran belum berhasil.</strong>
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if ($registrationOpen)
                                <div class="registration-card">
                                    <div style="padding-bottom:16px; border-bottom:1px solid var(--outline-variant);">
                                        <h2>Formulir Pendaftaran Webinar</h2>
                                        <p class="muted" style="margin:4px 0 0;">
                                            Tautan ruang Zoom dan e-sertifikat dikirimkan melalui email terdaftar.
                                        </p>
                                    </div>

                                    <form method="POST" action="{{ route('webinars.register', $webinar) }}" style="display:flex; flex-direction:column; gap:16px;">
                                        @csrf

                                        <div class="field">
                                            <label for="name">Nama Lengkap</label>
                                            <input
                                                id="name"
                                                name="name"
                                                type="text"
                                                value="{{ old('name') }}"
                                                placeholder="Contoh: dr. Budi Santoso"
                                                autocomplete="name"
                                                required
                                                class="@error('name') input-error @enderror"
                                            >
                                            @error('name')
                                                <p class="error-text">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="field">
                                            <label for="email">Alamat Email</label>
                                            <input
                                                id="email"
                                                name="email"
                                                type="email"
                                                value="{{ old('email') }}"
                                                placeholder="nama@institusi.ac.id"
                                                autocomplete="email"
                                                required
                                                class="@error('email') input-error @enderror"
                                            >
                                            @error('email')
                                                <p class="error-text">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="field">
                                            <label for="phone">Nomor HP / WhatsApp</label>
                                            <input
                                                id="phone"
                                                name="phone"
                                                type="tel"
                                                value="{{ old('phone') }}"
                                                placeholder="0812-3456-7890"
                                                autocomplete="tel"
                                                required
                                                class="@error('phone') input-error @enderror"
                                            >
                                            @error('phone')
                                                <p class="error-text">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="field">
                                            <label for="institution">Asal Institusi</label>
                                            <input
                                                id="institution"
                                                name="institution"
                                                type="text"
                                                value="{{ old('institution') }}"
                                                placeholder="Rumah Sakit / Fakultas / Puskesmas"
                                                autocomplete="organization"
                                                required
                                                class="@error('institution') input-error @enderror"
                                            >
                                            @error('institution')
                                                <p class="error-text">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-block">
                                            <span class="material-symbols-outlined" aria-hidden="true">how_to_reg</span>
                                            <span>Daftar Sekarang</span>
                                        </button>
                                    </form>
                                </div>
                            @elseif ($quotaFull)
                                <div class="registration-card">
                                    <div style="display:flex; align-items:flex-start; gap:12px;">
                                        <span class="material-symbols-outlined" style="color:var(--error); font-size:28px;" aria-hidden="true">event_busy</span>
                                        <div>
                                            <h2 style="color:var(--on-error-container);">Kuota Penuh</h2>
                                            <p style="margin:4px 0 0; font-size:14px; color:var(--on-error-container);">
                                                Maaf, seluruh kuota peserta untuk sesi ini telah terpenuhi. Pendaftaran ditutup otomatis.
                                            </p>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-outline btn-block" disabled style="cursor:not-allowed; opacity:0.7;">
                                        Pendaftaran Ditutup (Kuota Penuh)
                                    </button>
                                </div>
                            @else
                                <div class="registration-card">
                                    <div style="display:flex; align-items:flex-start; gap:12px;">
                                        <span class="material-symbols-outlined" style="color:var(--error); font-size:28px;" aria-hidden="true">event_busy</span>
                                        <div>
                                            <h2 style="color:var(--on-error-container);">Pendaftaran Ditutup</h2>
                                            <p style="margin:4px 0 0; font-size:14px; color:var(--on-error-container);">
                                                Batas waktu pendaftaran untuk webinar ini sudah lewat.
                                            </p>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-outline btn-block" disabled style="cursor:not-allowed; opacity:0.7;">
                                        Pendaftaran Ditutup
                                    </button>
                                </div>
                            @endif
                        </aside>
                    </div>
                </div>
            </section>
        </main>

        <footer class="public-footer">
            <div class="container">
                <p>{{ $footer ?: '© 2026 Fakultas Kedokteran Universitas Nusantara. Seluruh hak cipta dilindungi.' }}</p>
            </div>
        </footer>
    </div>
@endsection
