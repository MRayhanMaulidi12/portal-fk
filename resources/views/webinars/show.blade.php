@extends('layouts.public')

@section('title', $webinar->title.' - Portal Fakultas Kedokteran')

@section('content')
    <section class="bg-light-surface py-section">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl">
            {{-- Kolom Kiri --}}
            <div class="lg:col-span-7 flex flex-col gap-gutter-lg min-w-0">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs font-label text-label-sm text-light-on-surface-variant">
                    <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
                    <span class="material-symbols-outlined text-label-md" aria-hidden="true">chevron_right</span>
                    <a href="{{ route('webinars.index') }}" class="hover:text-light-primary">Kalender Webinar</a>
                    <span class="material-symbols-outlined text-label-md" aria-hidden="true">chevron_right</span>
                    <span class="text-light-primary">Detail Webinar</span>
                </nav>

                <header class="flex flex-col gap-gutter-sm">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        <span class="inline-flex items-center bg-gold-soft text-on-gold-soft px-3 py-1 rounded-full font-label text-label-sm">Webinar Fakultas</span>
                        @if ($deadlinePassed)
                            <span class="inline-flex items-center bg-light-surface-container-high text-light-on-surface-variant px-3 py-1 rounded-full font-label text-label-sm">Pendaftaran Ditutup</span>
                        @elseif ($quotaFull)
                            <span class="inline-flex items-center bg-light-error-container text-light-on-error-container px-3 py-1 rounded-full font-label text-label-sm">Kuota Penuh</span>
                        @else
                            <span class="inline-flex items-center bg-light-primary-container text-light-on-primary-container px-3 py-1 rounded-full font-label text-label-sm tabular-nums">Sisa {{ $remaining }} dari {{ $webinar->quota }} Kursi</span>
                        @endif
                    </div>
                    <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">{{ $webinar->title }}</h1>
                </header>

                <figure class="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-low m-0">
                    @if ($webinar->posterUrl())
                        <img src="{{ $webinar->posterUrl() }}" alt="Poster webinar {{ $webinar->title }}" class="w-full h-56 lg:h-[360px] object-cover">
                    @else
                        <div class="w-full h-56 lg:h-[360px] flex items-center justify-center bg-light-surface-container-low text-light-on-surface-variant">
                            <span class="material-symbols-outlined text-[64px]" aria-hidden="true">videocam</span>
                        </div>
                    @endif
                    <figcaption class="px-gutter-md py-gutter-sm font-body text-body-sm text-light-on-surface-variant border-t border-light-outline-variant">
                        Poster resmi webinar {{ $webinar->title }}.
                    </figcaption>
                </figure>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
                    <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-light-secondary">Jadwal Pelaksanaan</span>
                        <span class="font-title text-title-md text-light-on-surface tabular-nums">{{ $webinar->starts_at?->locale('id')->translatedFormat('l, d M Y') }}</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $webinar->starts_at?->format('H:i') }} WIB</span>
                    </div>
                    <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-light-secondary">Kuota Peserta</span>
                        <span class="font-title text-title-md text-light-on-surface tabular-nums">{{ $registeredCount }} / {{ $webinar->quota }} Terdaftar</span>
                        <span class="font-body text-body-sm {{ $remaining > 0 ? 'text-light-primary' : 'text-light-on-surface-variant' }} tabular-nums">
                            {{ $remaining > 0 ? 'Tersisa '.$remaining.' kursi' : 'Seluruh kursi sudah terisi' }}
                        </span>
                    </div>
                    <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-light-secondary">Batas Pendaftaran</span>
                        <span class="font-title text-title-md text-light-on-surface tabular-nums">{{ $webinar->registration_deadline?->locale('id')->translatedFormat('d F Y') }}</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">Pukul {{ $webinar->registration_deadline?->format('H:i') }} WIB</span>
                    </div>
                </div>

                <div class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
                    <h2 class="font-title text-title-lg text-light-on-surface">Pembicara</h2>
                    <div class="flex items-start gap-gutter-md">
                        <div class="w-11 h-11 rounded-full bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">person</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-title text-title-md text-light-on-surface">{{ $webinar->speaker }}</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Pembicara Webinar Fakultas Kedokteran</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-gutter-sm">
                    <h2 class="font-title text-title-lg text-light-on-surface">Deskripsi Webinar</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty whitespace-pre-line m-0">
                        {{ $webinar->description }}
                    </p>
                </div>

                <div class="pt-gutter-sm">
                    <a href="{{ route('webinars.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Kalender Webinar</span>
                    </a>
                </div>
            </div>

            {{-- Kolom Kanan --}}
            <aside id="formulir" class="lg:col-span-5 flex flex-col gap-gutter-lg min-w-0">
                @if (session('status'))
                    <div class="bg-light-primary-container border border-light-primary rounded-md p-gutter-lg flex items-start gap-gutter-md" role="status">
                        <span class="material-symbols-outlined text-headline-md text-light-primary shrink-0" aria-hidden="true">check_circle</span>
                        <div class="flex flex-col gap-gutter-xs">
                            <h3 class="font-title text-title-md text-light-on-primary-container">Pendaftaran Berhasil</h3>
                            <p class="font-body text-body-sm text-light-on-primary-container">{{ session('status') }}</p>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="bg-light-error-container border border-light-error rounded-md p-gutter-lg flex items-start gap-gutter-md" role="alert">
                        <span class="material-symbols-outlined text-headline-md text-light-error shrink-0" aria-hidden="true">error</span>
                        <div class="flex flex-col gap-gutter-xs">
                            <h3 class="font-title text-title-md text-light-on-error-container">Pendaftaran belum berhasil.</h3>
                            <ul class="list-disc pl-5 font-body text-body-sm text-light-on-error-container">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @if ($registrationOpen)
                    <div class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
                        <div class="pb-gutter-sm border-b border-light-outline-variant">
                            <h2 class="font-title text-title-lg text-light-on-surface">Formulir Pendaftaran Webinar</h2>
                        </div>

                        <form method="POST" action="{{ route('webinars.register', $webinar) }}" class="flex flex-col gap-gutter-md">
                            @csrf

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="name" class="font-label text-label-md text-light-on-surface">Nama Lengkap</label>
                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name') }}"
                                    placeholder="Contoh: dr. Budi Santoso"
                                    autocomplete="name"
                                    required
                                    class="w-full min-h-[44px] rounded border bg-light-surface text-light-on-surface font-body text-body-md px-3 py-2 focus:border-light-primary focus:outline focus:outline-2 focus:outline-light-primary {{ $errors->has('name') ? 'border-light-error' : 'border-light-outline' }}"
                                >
                                @error('name')
                                    <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="email" class="font-label text-label-md text-light-on-surface">Alamat Email</label>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    placeholder="nama@institusi.ac.id"
                                    autocomplete="email"
                                    required
                                    class="w-full min-h-[44px] rounded border bg-light-surface text-light-on-surface font-body text-body-md px-3 py-2 focus:border-light-primary focus:outline focus:outline-2 focus:outline-light-primary {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline' }}"
                                >
                                @error('email')
                                    <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="phone" class="font-label text-label-md text-light-on-surface">Nomor HP / WhatsApp</label>
                                <input
                                    id="phone"
                                    name="phone"
                                    type="tel"
                                    value="{{ old('phone') }}"
                                    placeholder="0812-3456-7890"
                                    autocomplete="tel"
                                    required
                                    class="w-full min-h-[44px] rounded border bg-light-surface text-light-on-surface font-body text-body-md px-3 py-2 tabular-nums focus:border-light-primary focus:outline focus:outline-2 focus:outline-light-primary {{ $errors->has('phone') ? 'border-light-error' : 'border-light-outline' }}"
                                >
                                @error('phone')
                                    <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="institution" class="font-label text-label-md text-light-on-surface">Asal Institusi</label>
                                <input
                                    id="institution"
                                    name="institution"
                                    type="text"
                                    value="{{ old('institution') }}"
                                    placeholder="Rumah Sakit / Fakultas / Puskesmas"
                                    autocomplete="organization"
                                    required
                                    class="w-full min-h-[44px] rounded border bg-light-surface text-light-on-surface font-body text-body-md px-3 py-2 focus:border-light-primary focus:outline focus:outline-2 focus:outline-light-primary {{ $errors->has('institution') ? 'border-light-error' : 'border-light-outline' }}"
                                >
                                @error('institution')
                                    <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <button
                                type="submit"
                                class="w-full inline-flex items-center justify-center gap-gutter-xs bg-light-primary text-light-on-primary py-3 min-h-[44px] px-gutter-md rounded font-label text-label-lg hover:opacity-95 transition-opacity"
                            >
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">how_to_reg</span>
                                <span>Daftar Sekarang</span>
                            </button>
                        </form>
                    </div>
                @elseif ($quotaFull)
                    <div class="bg-light-error-container border border-light-error rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
                        <div class="flex items-start gap-gutter-md">
                            <span class="material-symbols-outlined text-headline-md text-light-error shrink-0" aria-hidden="true">event_busy</span>
                            <div class="flex flex-col gap-gutter-xs">
                                <h2 class="font-title text-title-md text-light-on-error-container">Kuota Penuh</h2>
                                <p class="font-body text-body-sm text-light-on-error-container">
                                    Maaf, seluruh kuota peserta untuk sesi ini telah terpenuhi. Pendaftaran ditutup otomatis.
                                </p>
                            </div>
                        </div>
                        <button
                            type="button"
                            disabled
                            class="w-full py-2.5 min-h-[44px] px-gutter-md rounded bg-light-surface text-light-on-surface-variant border border-light-outline-variant font-label text-label-md opacity-70 cursor-not-allowed"
                        >
                            Pendaftaran Ditutup (Kuota Penuh)
                        </button>
                    </div>
                @else
                    <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
                        <div class="flex items-start gap-gutter-md">
                            <span class="material-symbols-outlined text-headline-md text-light-error shrink-0" aria-hidden="true">event_busy</span>
                            <div class="flex flex-col gap-gutter-xs">
                                <h2 class="font-title text-title-md text-light-on-surface">Pendaftaran Ditutup</h2>
                                <p class="font-body text-body-sm text-light-on-surface-variant">
                                    Batas waktu pendaftaran untuk webinar ini sudah lewat.
                                </p>
                            </div>
                        </div>
                        <button
                            type="button"
                            disabled
                            class="w-full py-2.5 min-h-[44px] px-gutter-md rounded bg-light-surface text-light-on-surface-variant border border-light-outline-variant font-label text-label-md opacity-70 cursor-not-allowed"
                        >
                            Pendaftaran Ditutup
                        </button>
                    </div>
                @endif
            </aside>
        </div>
    </section>
@endsection
