@extends('layouts.public')

@section('title', 'Fasilitas - Portal Fakultas Kedokteran')

@section('content')
    @include('partials.page-header', [
        'breadcrumbs' => [
            'Beranda' => route('home'),
            'Fasilitas' => null,
        ],
        'title' => 'Fasilitas Pendidikan & Riset',
        'subtitle' => 'Sarana laboratorium modern, pusat simulasi klinis, perpustakaan medis, dan rumah sakit pendidikan yang mendukung pembelajaran mahasiswa.',
    ])

    <section class="bg-light-surface py-section">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-page-margin flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            @if ($facilities->isEmpty())
                <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg text-center font-body text-body-md text-light-on-surface-variant">
                    Belum ada fasilitas yang tersedia.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($facilities as $facility)
                        <article class="bg-light-surface border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full">
                            <div class="w-full h-48 bg-light-surface-container-low overflow-hidden">
                                @if ($facility->imageUrl())
                                    <img src="{{ $facility->imageUrl() }}" alt="{{ $facility->name }}" class="w-full h-full object-cover">
                                @else
                                    <span class="w-full h-full flex items-center justify-center text-light-on-surface-variant">
                                        <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">apartment</span>
                                    </span>
                                @endif
                            </div>
                            <div class="p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-sm flex-1">
                                <header class="flex flex-col gap-gutter-xs">
                                    <span class="inline-flex self-start items-center bg-light-primary-container text-light-on-primary-container px-2.5 py-0.5 rounded-full font-label text-label-sm">
                                        Fasilitas
                                    </span>
                                    <h2 class="font-title text-title-md lg:text-title-lg text-light-on-surface">{{ $facility->name }}</h2>
                                </header>
                                <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant text-pretty">
                                    {{ $facility->description }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>

                @include('partials.pagination', ['paginator' => $facilities, 'itemLabel' => 'fasilitas'])
            @endif
        </div>
    </section>
@endsection
