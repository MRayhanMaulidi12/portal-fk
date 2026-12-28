@extends('layouts.public')

@section('title', 'Pengumuman - Portal Fakultas Kedokteran')

@section('content')
    @include('partials.page-header', [
        'breadcrumbs' => [
            'Beranda' => route('home'),
            'Pengumuman' => null,
        ],
        'title' => 'Pengumuman Resmi',
        'subtitle' => 'Informasi resmi terkait jadwal akademik, registrasi semester, rotasi kepaniteraan klinik, beasiswa, dan administrasi kemahasiswaan.',
    ])

    <section class="bg-light-surface py-section">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-page-margin flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            @if ($announcements->isEmpty())
                <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg text-center font-body text-body-md text-light-on-surface-variant">
                    Belum ada pengumuman yang dipublikasikan.
                </div>
            @else
                <div class="flex flex-col gap-gutter-md">
                    @foreach ($announcements as $announcement)
                        <article class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md">
                            <div class="flex flex-col gap-gutter-xs flex-1 min-w-0">
                                <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">
                                    {{ $announcement->published_at?->locale('id')->translatedFormat('d F Y') }}
                                </span>
                                <h2 class="font-title text-title-md lg:text-title-lg text-light-on-surface text-balance">
                                    <a href="{{ route('announcements.show', $announcement) }}" class="hover:text-light-primary">{{ $announcement->title }}</a>
                                </h2>
                                <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant max-w-prose text-pretty">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($announcement->body), 160) }}
                                </p>
                            </div>
                            <a href="{{ route('announcements.show', $announcement) }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 min-h-[44px] rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low font-label text-label-md shrink-0 self-start lg:self-center">
                                <span>Baca Detail</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </a>
                        </article>
                    @endforeach
                </div>

                @include('partials.pagination', ['paginator' => $announcements, 'itemLabel' => 'pengumuman'])
            @endif
        </div>
    </section>
@endsection
