@extends('layouts.public')

@section('title', 'Kalender Webinar - Portal Fakultas Kedokteran')

@section('content')
    @include('partials.page-header', [
        'breadcrumbs' => [
            'Beranda' => route('home'),
            'Kalender Webinar' => null,
        ],
        'title' => 'Kalender Webinar Ilmiah',
        'subtitle' => 'Jadwal seminar daring, kuliah tamu pakar klinis, dan pelatihan kedokteran berkelanjutan bagi sivitas akademika dan tenaga kesehatan.',
    ])

    <section class="bg-light-surface py-section">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-page-margin flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            {{-- Filter Bulan --}}
            <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-md flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md">
                <div class="hidden lg:flex flex-wrap items-center gap-gutter-xs" role="group" aria-label="Filter bulan webinar">
                    <a
                        href="{{ route('webinars.index') }}"
                        class="px-gutter-md py-2 rounded font-label text-label-md {{ $selectedMonth === '' ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container' }}"
                        @if ($selectedMonth === '') aria-current="true" @endif
                    >Semua Bulan</a>
                    @foreach ($monthOptions as $month)
                        <a
                            href="{{ route('webinars.index', ['bulan' => $month['value']]) }}"
                            class="px-gutter-md py-2 rounded font-label text-label-md {{ $selectedMonth === $month['value'] ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container' }}"
                            @if ($selectedMonth === $month['value']) aria-current="true" @endif
                        >{{ $month['label'] }}</a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('webinars.index') }}" class="flex flex-col lg:flex-row lg:items-center gap-gutter-xs lg:gap-gutter-sm w-full lg:w-auto">
                    <label for="select-bulan" class="font-label text-label-md text-light-on-surface-variant shrink-0">Pilih Bulan:</label>
                    <select
                        id="select-bulan"
                        name="bulan"
                        onchange="this.form.submit()"
                        class="w-full lg:w-auto min-h-[44px] rounded border border-light-outline bg-light-surface text-light-on-surface font-body text-body-md py-2 px-3 focus:border-light-primary focus:outline focus:outline-2 focus:outline-light-primary"
                    >
                        <option value="">Semua Bulan</option>
                        @foreach ($monthOptions as $month)
                            <option value="{{ $month['value'] }}" @selected($selectedMonth === $month['value'])>{{ $month['label'] }}</option>
                        @endforeach
                    </select>
                    <noscript>
                        <button type="submit" class="px-gutter-md py-2 rounded bg-light-primary text-light-on-primary font-label text-label-md">Terapkan</button>
                    </noscript>
                </form>
            </div>

            @if ($webinars->isEmpty())
                <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg text-center font-body text-body-md text-light-on-surface-variant">
                    Belum ada webinar pada bulan yang dipilih.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($webinars as $webinar)
                        @php
                            $registered = $webinar->registrations_count;
                            $remaining = max(0, $webinar->quota - $registered);
                            $quotaFull = $registered >= $webinar->quota;
                            $deadlinePassed = now()->greaterThan($webinar->registration_deadline);
                            $isOpen = ! $quotaFull && ! $deadlinePassed;
                        @endphp
                        <article class="bg-light-surface border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full">
                            <a href="{{ route('webinars.show', $webinar) }}" class="block w-full h-40 lg:h-44 bg-light-surface-container-low overflow-hidden">
                                @if ($webinar->posterUrl())
                                    <img src="{{ $webinar->posterUrl() }}" alt="{{ $webinar->title }}" class="w-full h-full object-cover">
                                @else
                                    <span class="w-full h-full flex items-center justify-center text-light-on-surface-variant">
                                        <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">videocam</span>
                                    </span>
                                @endif
                            </a>
                            <div class="p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-sm flex-1">
                                <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                                    @if ($quotaFull)
                                        <span class="inline-flex items-center bg-light-error-container text-light-on-error-container px-2.5 py-0.5 rounded-full font-label text-label-sm">Kuota Penuh</span>
                                    @elseif ($deadlinePassed)
                                        <span class="inline-flex items-center bg-light-surface-container-high text-light-on-surface-variant px-2.5 py-0.5 rounded-full font-label text-label-sm">Pendaftaran Ditutup</span>
                                    @else
                                        <span class="inline-flex items-center bg-light-primary-container text-light-on-primary-container px-2.5 py-0.5 rounded-full font-label text-label-sm tabular-nums">Sisa {{ $remaining }}/{{ $webinar->quota }} Kursi</span>
                                    @endif
                                    <span class="font-label text-label-sm text-light-secondary tabular-nums">
                                        {{ $webinar->starts_at?->locale('id')->translatedFormat('j M Y') }}
                                    </span>
                                </div>

                                <h2 class="font-title text-title-md lg:text-title-lg text-light-on-surface text-balance">
                                    <a href="{{ route('webinars.show', $webinar) }}" class="hover:text-light-primary">{{ $webinar->title }}</a>
                                </h2>

                                <div class="flex flex-col gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                                    <div class="flex items-center gap-gutter-xs">
                                        <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">person</span>
                                        <span>{{ $webinar->speaker }}</span>
                                    </div>
                                    <div class="flex items-center gap-gutter-xs">
                                        <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">schedule</span>
                                        <span class="tabular-nums">{{ $webinar->starts_at?->format('H.i') }} WIB</span>
                                    </div>
                                </div>

                                <div class="mt-auto pt-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                                    <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">
                                        @if ($quotaFull)
                                            {{ $registered }}/{{ $webinar->quota }} Terdaftar
                                        @else
                                            Batas: {{ $webinar->registration_deadline?->locale('id')->translatedFormat('j M Y') }}
                                        @endif
                                    </span>
                                    @if ($isOpen)
                                        <a href="{{ route('webinars.show', $webinar) }}#formulir" class="inline-flex items-center gap-gutter-xs px-3 py-2 min-h-[40px] rounded bg-light-primary text-light-on-primary font-label text-label-md hover:opacity-95">
                                            <span>Daftar</span>
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                        </a>
                                    @else
                                        <a href="{{ route('webinars.show', $webinar) }}" class="inline-flex items-center gap-gutter-xs px-3 py-2 min-h-[40px] rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant font-label text-label-md">
                                            <span>Lihat Detail</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @include('partials.pagination', ['paginator' => $webinars, 'itemLabel' => 'webinar'])
            @endif
        </div>
    </section>
@endsection
