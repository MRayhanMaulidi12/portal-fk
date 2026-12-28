@extends('layouts.public')

@section('title', $news->title.' - Portal Fakultas Kedokteran')

@section('content')
    <section class="bg-light-surface py-section">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl">
            <article class="lg:col-span-8 flex flex-col gap-gutter-lg min-w-0">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs font-label text-label-sm text-light-on-surface-variant">
                    <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
                    <span class="material-symbols-outlined text-label-md" aria-hidden="true">chevron_right</span>
                    <a href="{{ route('news.index') }}" class="hover:text-light-primary">Berita</a>
                    <span class="material-symbols-outlined text-label-md" aria-hidden="true">chevron_right</span>
                    <span class="text-light-primary">Detail Berita</span>
                </nav>

                <header class="flex flex-col gap-gutter-md">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">
                            {{ $news->published_at?->locale('id')->translatedFormat('d F Y') }}
                        </span>
                        <span class="font-label text-label-sm text-light-on-surface-variant">• Oleh Tim Humas Fakultas Kedokteran</span>
                    </div>
                    <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">{{ $news->title }}</h1>
                </header>

                @if ($news->imageUrl())
                    <figure class="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
                        <img src="{{ $news->imageUrl() }}" alt="{{ $news->title }}" class="w-full h-56 lg:h-[380px] object-cover">
                    </figure>
                @endif

                <div class="font-body text-body-md lg:text-body-lg text-light-on-surface text-pretty whitespace-pre-line max-w-prose">
                    {{ $news->body }}
                </div>

                <div class="pt-gutter-md border-t border-light-outline-variant">
                    <a href="{{ route('news.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Daftar Berita</span>
                    </a>
                </div>
            </article>

            @if ($related->isNotEmpty())
                <aside class="lg:col-span-4 flex flex-col gap-gutter-md">
                    <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                        <h2 class="font-title text-title-lg text-light-on-surface">Berita Lainnya</h2>
                        <div class="flex flex-col gap-gutter-md border-t border-light-outline-variant pt-gutter-md">
                            @foreach ($related as $item)
                                <a href="{{ route('news.show', $item) }}" class="flex flex-col gap-gutter-xs hover:text-light-primary {{ $loop->first ? '' : 'pt-gutter-sm border-t border-light-outline-variant' }}">
                                    <span class="font-label text-label-sm text-light-secondary tabular-nums">
                                        {{ $item->published_at?->locale('id')->translatedFormat('d F Y') }}
                                    </span>
                                    <span class="font-title text-title-md text-light-on-surface">{{ $item->title }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </aside>
            @endif
        </div>
    </section>
@endsection
