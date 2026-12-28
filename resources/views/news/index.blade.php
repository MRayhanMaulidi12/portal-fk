@extends('layouts.public')

@section('title', 'Berita - Portal Fakultas Kedokteran')

@section('content')
    @include('partials.page-header', [
        'breadcrumbs' => [
            'Beranda' => route('home'),
            'Berita' => null,
        ],
        'title' => 'Berita Fakultas Kedokteran',
        'subtitle' => 'Kabar terbaru seputar kegiatan akademik, capaian riset klinis, kerja sama rumah sakit pendidikan, dan pengabdian masyarakat.',
    ])

    <section class="bg-light-surface py-section">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-page-margin flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            @if ($news->isEmpty())
                <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg text-center font-body text-body-md text-light-on-surface-variant">
                    Belum ada berita yang dipublikasikan.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($news as $newsItem)
                        <article class="bg-light-surface border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full">
                            <a href="{{ route('news.show', $newsItem) }}" class="block w-full h-40 lg:h-48 bg-light-surface-container-low overflow-hidden">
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
                                    <h2 class="font-title text-title-md lg:text-title-lg text-light-on-surface text-balance">
                                        <a href="{{ route('news.show', $newsItem) }}" class="hover:text-light-primary">{{ $newsItem->title }}</a>
                                    </h2>
                                </header>
                                <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant text-pretty">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($newsItem->body), 130) }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>

                @include('partials.pagination', ['paginator' => $news, 'itemLabel' => 'berita'])
            @endif
        </div>
    </section>
@endsection
