@extends('layouts.public')

@section('title', 'Visi dan Misi - Portal Fakultas Kedokteran')

@section('content')
    @include('partials.page-header', [
        'breadcrumbs' => [
            'Beranda' => route('home'),
            'Visi dan Misi' => null,
        ],
        'title' => 'Visi, Misi, dan Tujuan Fakultas',
        'subtitle' => 'Landasan strategis Fakultas Kedokteran Universitas Nusantara dalam menyelenggarakan pendidikan dokter, riset biomedis, dan pengabdian kepada masyarakat.',
    ])

    @php
        $vision = $settings['vision'] ?? null;
        $missionLines = collect(preg_split('/\r\n|\r|\n/', (string) ($settings['mission'] ?? '')))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values();
        $missionIcons = ['menu_book', 'biotech', 'volunteer_activism', 'verified_user'];
    @endphp

    {{-- Visi --}}
    <section class="bg-light-surface py-section border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-4 flex flex-col gap-gutter-xs">
                <span class="inline-flex self-start items-center bg-gold-soft text-on-gold-soft px-3 py-1 rounded-full font-label text-label-sm">Visi Fakultas</span>
                <h2 class="font-headline text-headline-md lg:text-headline-lg text-light-on-surface">Visi Fakultas</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Arah jangka panjang pengembangan institusi pendidikan kedokteran dan rumah sakit pendidikan.
                </p>
            </div>
            <div class="lg:col-span-8">
                <div class="bg-light-primary text-light-on-primary rounded-md p-gutter-lg lg:p-gutter-xl border-b-4 border-gold flex flex-col gap-gutter-md">
                    <span class="material-symbols-outlined text-headline-lg text-light-secondary-container" aria-hidden="true">format_quote</span>
                    <p class="font-headline text-title-lg lg:text-headline-md text-light-on-primary text-balance">
                        {{ $vision ?: 'Visi fakultas belum diatur.' }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Misi --}}
    <section class="bg-light-surface-container-low py-section border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-page-margin flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-secondary">Langkah Pelaksanaan</span>
                <h2 class="font-headline text-headline-md lg:text-headline-lg text-light-on-surface">Misi Fakultas Kedokteran</h2>
            </div>

            @if ($missionLines->isEmpty())
                <div class="rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg text-center font-body text-body-md text-light-on-surface-variant">
                    Misi fakultas belum diatur.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                    @foreach ($missionLines as $index => $mission)
                        <article class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex gap-gutter-md h-full">
                            <div class="w-11 h-11 rounded {{ $index % 2 === 0 ? 'bg-light-primary-container text-light-on-primary-container' : 'bg-gold-soft text-on-gold-soft' }} flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $missionIcons[$index % count($missionIcons)] }}</span>
                            </div>
                            <div class="flex flex-col gap-gutter-xs">
                                <h3 class="font-title text-title-md lg:text-title-lg text-light-on-surface">Misi {{ $index + 1 }}</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $mission }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Tujuan Strategis --}}
    <section class="bg-light-surface py-section">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl">
            <div class="lg:col-span-5 flex flex-col gap-gutter-sm">
                <span class="font-label text-label-md text-light-secondary">Sasaran Mutu</span>
                <h2 class="font-headline text-headline-md lg:text-headline-lg text-light-on-surface">Tujuan Strategis</h2>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-prose">
                    Indikator capaian utama yang dievaluasi secara berkala melalui sistem penjaminan mutu internal dan akreditasi nasional.
                </p>
            </div>
            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                @foreach ([
                    'Menghasilkan lulusan dokter dengan tingkat kelulusan Uji Kompetensi Mahasiswa Program Profesi Dokter (UKMPPD) di atas 95% pada kesempatan pertama.',
                    'Meningkatkan publikasi ilmiah bereputasi internasional dan hilirisasi inovasi alat kesehatan hasil kolaborasi dosen dan mahasiswa.',
                    'Memperluas jejaring rumah sakit pendidikan utama dan satelit untuk pemerataan pengalaman klinis mahasiswa di berbagai daerah.',
                ] as $goal)
                    <div class="border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex items-start gap-gutter-md">
                        <span class="material-symbols-outlined text-headline-md text-light-primary shrink-0" aria-hidden="true">check_circle</span>
                        <p class="font-body text-body-md lg:text-body-lg text-light-on-surface">{{ $goal }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
