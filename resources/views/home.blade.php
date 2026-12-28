@extends('layouts.public')

@section('title', 'Beranda - Portal Fakultas Kedokteran')

@section('content')
    {{-- Hero --}}
    <section id="beranda" class="bg-light-surface border-b border-light-outline-variant py-section">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="order-2 lg:order-1 lg:col-span-6 flex flex-col gap-gutter-md lg:gap-gutter-lg">
                <div>
                    <span class="inline-flex items-center gap-gutter-xs bg-gold-soft text-on-gold-soft px-3 py-1 rounded-full font-label text-label-sm" role="status">
                        Akreditasi Unggul • Tahun Akademik 2026/2027
                    </span>
                </div>

                <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">
                    {{ $settings['hero_title'] ?? 'Mencetak Dokter Unggul, Humanis, dan Berbasis Riset' }}
                </h1>

                <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant text-pretty max-w-prose">
                    {{ $settings['hero_subtitle'] ?? 'Fakultas Kedokteran Universitas Nusantara mengintegrasikan pendidikan klinis modern, laboratorium simulasi terpadu, dan pengabdian kesehatan masyarakat di seluruh Indonesia.' }}
                </p>

                <div class="flex flex-col sm:flex-row flex-wrap sm:items-center gap-gutter-sm lg:gap-gutter-md pt-gutter-xs">
                    <a
                        href="{{ route('study-programs.index') }}"
                        class="inline-flex items-center justify-center gap-gutter-sm bg-light-primary text-light-on-primary px-gutter-lg py-3 min-h-[44px] rounded font-label text-label-lg hover:opacity-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors w-full sm:w-auto"
                    >
                        Jelajahi Program Studi
                    </a>
                    <a
                        href="{{ route('webinars.index') }}"
                        class="inline-flex items-center justify-center gap-gutter-sm bg-light-surface text-light-primary border border-light-outline-variant px-gutter-lg py-3 min-h-[44px] rounded font-label text-label-lg hover:bg-light-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors w-full sm:w-auto"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
                        <span>Lihat Kalender Webinar</span>
                    </a>
                </div>
            </div>

            <div class="order-1 lg:order-2 lg:col-span-6">
                <div class="rounded-md lg:rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
                    <img
                        src="{{ asset('images/hero_campus_fk.jpg') }}"
                        alt="Gedung utama Fakultas Kedokteran Universitas Nusantara"
                        class="w-full h-48 lg:h-[380px] object-cover"
                    >
                </div>
            </div>
        </div>
    </section>

    {{-- Sambutan Dekan --}}
    <section class="bg-light-surface-container-low py-section border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-4">
                <div class="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface">
                    <img
                        src="{{ asset('images/dekan_portrait.jpg') }}"
                        alt="Dekan Fakultas Kedokteran Universitas Nusantara"
                        class="w-full h-56 lg:h-[360px] object-cover object-top"
                    >
                </div>
            </div>

            <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                <span class="font-label text-label-md text-light-secondary">Sambutan Dekan</span>
                <h2 class="font-headline text-headline-md lg:text-headline-lg text-light-on-surface text-balance">
                    Membangun Masa Depan Layanan Kesehatan Melalui Pendidikan Berkualitas
                </h2>
                <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant text-pretty max-w-prose">
                    {{ $settings['dean_welcome'] ?? 'Selamat datang di portal resmi Fakultas Kedokteran Universitas Nusantara.' }}
                </p>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-prose">
                    Portal ini menjadi pusat informasi terpadu bagi calon mahasiswa, sivitas akademika, dan mitra klinis untuk mengikuti perkembangan akademik, pengumuman resmi, serta agenda seminar ilmiah fakultas.
                </p>
                <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-md">
                    <div>
                        <p class="font-title text-title-md text-light-on-surface">Dekan Fakultas Kedokteran</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Universitas Nusantara</p>
                    </div>
                    <a href="{{ route('visi-misi') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
                        <span>Visi &amp; Misi Fakultas</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Berita Terbaru --}}
    <section id="berita" class="bg-light-surface py-section">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-page-margin flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md lg:gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-secondary">Kabar Kampus</span>
                    <h2 class="font-headline text-headline-md lg:text-headline-lg text-light-on-surface">Berita Terbaru</h2>
                </div>
                <a href="{{ route('news.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline shrink-0">
                    <span>Lihat Semua Berita</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            @if ($news->isEmpty())
                <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg text-center font-body text-body-md text-light-on-surface-variant">
                    Belum ada berita yang dipublikasikan.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($news as $newsItem)
                        <article class="bg-light-surface border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full">
                            <a href="{{ route('news.show', $newsItem) }}" class="block w-full h-48 bg-light-surface-container-low overflow-hidden">
                                @if ($newsItem->imageUrl())
                                    <img src="{{ $newsItem->imageUrl() }}" alt="{{ $newsItem->title }}" class="w-full h-full object-cover">
                                @else
                                    <span class="w-full h-full flex items-center justify-center text-light-on-surface-variant">
                                        <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">newspaper</span>
                                    </span>
                                @endif
                            </a>
                            <div class="p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-sm flex-1">
                                <header class="flex flex-col gap-gutter-xs">
                                    <p class="font-label text-label-sm text-light-on-surface-variant tabular-nums">
                                        {{ $newsItem->published_at?->locale('id')->translatedFormat('d F Y') }}
                                    </p>
                                    <h3 class="font-title text-title-md lg:text-title-lg text-light-on-surface text-balance">
                                        <a href="{{ route('news.show', $newsItem) }}" class="hover:text-light-primary">{{ $newsItem->title }}</a>
                                    </h3>
                                </header>
                                <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant text-pretty">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($newsItem->body), 120) }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Pengumuman & Webinar Terdekat --}}
    <section class="bg-light-surface-container-low py-section border-t border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl">
            <div id="pengumuman" class="lg:col-span-5 flex flex-col gap-gutter-md lg:gap-gutter-lg">
                <div class="flex items-end justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-secondary">Informasi Resmi</span>
                        <h2 class="font-headline text-headline-md text-light-on-surface">Pengumuman</h2>
                    </div>
                    <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-primary hover:underline">
                        <span>Semua</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                @if ($announcements->isEmpty())
                    <div class="rounded-md border border-light-outline-variant bg-light-surface p-gutter-md text-center font-body text-body-sm text-light-on-surface-variant">
                        Belum ada pengumuman terbaru.
                    </div>
                @else
                    <div class="flex flex-col gap-gutter-md">
                        @foreach ($announcements as $announcement)
                            <a
                                href="{{ route('announcements.show', $announcement) }}"
                                class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-xs hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors"
                            >
                                <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">
                                    {{ $announcement->published_at?->locale('id')->translatedFormat('d M Y') }}
                                </span>
                                <h3 class="font-title text-title-md text-light-on-surface">{{ $announcement->title }}</h3>
                                <p class="font-body text-body-sm text-light-on-surface-variant">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($announcement->body), 100) }}
                                </p>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div id="webinar" class="lg:col-span-7 flex flex-col gap-gutter-md lg:gap-gutter-lg">
                <div class="flex items-end justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-secondary">Agenda Ilmiah</span>
                        <h2 class="font-headline text-headline-md text-light-on-surface">Webinar Terdekat</h2>
                    </div>
                    <a href="{{ route('webinars.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-primary hover:underline">
                        <span>Kalender Webinar</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                @if ($webinars->isEmpty())
                    <div class="rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg text-center font-body text-body-md text-light-on-surface-variant">
                        Belum ada jadwal webinar terdekat.
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                        @foreach ($webinars as $webinar)
                            @php
                                $registered = $webinar->registrations_count;
                                $remaining = max(0, $webinar->quota - $registered);
                                $quotaFull = $registered >= $webinar->quota;
                                $deadlinePassed = now()->greaterThan($webinar->registration_deadline);
                                $isOpen = ! $quotaFull && ! $deadlinePassed;
                            @endphp
                            <article class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col justify-between gap-gutter-md h-full">
                                <div class="flex flex-col gap-gutter-sm">
                                    <header class="flex flex-col gap-gutter-xs">
                                        @if ($quotaFull)
                                            <span class="inline-flex self-start items-center bg-light-error-container text-light-on-error-container px-2.5 py-0.5 rounded-full font-label text-label-sm">Kuota Penuh</span>
                                        @elseif ($deadlinePassed)
                                            <span class="inline-flex self-start items-center bg-light-surface-container-high text-light-on-surface-variant px-2.5 py-0.5 rounded-full font-label text-label-sm">Pendaftaran Ditutup</span>
                                        @else
                                            <span class="inline-flex self-start items-center bg-light-primary-container text-light-on-primary-container px-2.5 py-0.5 rounded-full font-label text-label-sm">Pendaftaran Dibuka</span>
                                        @endif
                                        <p class="font-label text-label-sm text-light-primary tabular-nums">
                                            {{ $webinar->starts_at?->locale('id')->translatedFormat('j F Y') }} • {{ $webinar->starts_at?->format('H.i') }} WIB
                                        </p>
                                        <h3 class="font-title text-title-lg text-light-on-surface text-balance">
                                            <a href="{{ route('webinars.show', $webinar) }}" class="hover:text-light-primary">{{ $webinar->title }}</a>
                                        </h3>
                                    </header>
                                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                        Pembicara: {{ $webinar->speaker }}
                                    </p>
                                    <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
                                        @if ($quotaFull)
                                            Kuota penuh: {{ $registered }} dari {{ $webinar->quota }} peserta
                                        @else
                                            Kuota tersisa: {{ $remaining }} dari {{ $webinar->quota }} peserta
                                        @endif
                                    </p>
                                </div>
                                <footer class="pt-gutter-xs">
                                    @if ($isOpen)
                                        <a
                                            href="{{ route('webinars.show', $webinar) }}#formulir"
                                            class="inline-flex items-center justify-center gap-gutter-sm bg-light-primary text-light-on-primary px-gutter-md py-2.5 min-h-[44px] rounded font-label text-label-md hover:opacity-95 transition-colors w-full"
                                        >
                                            Daftar Webinar
                                        </a>
                                    @else
                                        <a
                                            href="{{ route('webinars.show', $webinar) }}"
                                            class="inline-flex items-center justify-center gap-gutter-sm bg-light-surface text-light-primary border border-light-outline-variant px-gutter-md py-2.5 min-h-[44px] rounded font-label text-label-md hover:bg-light-surface-container-low transition-colors w-full"
                                        >
                                            Lihat Detail
                                        </a>
                                    @endif
                                </footer>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
