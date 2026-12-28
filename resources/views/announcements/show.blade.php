@extends('layouts.public')

@section('title', $announcement->title.' - Portal Fakultas Kedokteran')

@section('content')
    <section class="bg-light-surface py-section">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl">
            <article class="lg:col-span-8 flex flex-col gap-gutter-lg min-w-0">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs font-label text-label-sm text-light-on-surface-variant">
                    <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
                    <span class="material-symbols-outlined text-label-md" aria-hidden="true">chevron_right</span>
                    <a href="{{ route('announcements.index') }}" class="hover:text-light-primary">Pengumuman</a>
                    <span class="material-symbols-outlined text-label-md" aria-hidden="true">chevron_right</span>
                    <span class="text-light-primary">Detail Pengumuman</span>
                </nav>

                <header class="flex flex-col gap-gutter-md pb-gutter-lg border-b border-light-outline-variant">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">
                            {{ $announcement->published_at?->locale('id')->translatedFormat('d F Y') }}
                        </span>
                    </div>
                    <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">{{ $announcement->title }}</h1>
                    <p class="font-body text-body-sm text-light-on-surface-variant">
                        Diterbitkan oleh Fakultas Kedokteran Universitas Nusantara
                    </p>
                </header>

                <div class="font-body text-body-md lg:text-body-lg text-light-on-surface text-pretty whitespace-pre-line max-w-prose">
                    {{ $announcement->body }}
                </div>

                <div class="pt-gutter-md border-t border-light-outline-variant">
                    <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Daftar Pengumuman</span>
                    </a>
                </div>
            </article>

            <aside class="lg:col-span-4 flex flex-col gap-gutter-md lg:gap-gutter-lg">
                @if ($related->isNotEmpty())
                    <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                        <h2 class="font-title text-title-lg text-light-on-surface">Pengumuman Lainnya</h2>
                        <div class="flex flex-col gap-gutter-md border-t border-light-outline-variant pt-gutter-md">
                            @foreach ($related as $item)
                                <a href="{{ route('announcements.show', $item) }}" class="flex flex-col gap-gutter-xs hover:text-light-primary {{ $loop->first ? '' : 'pt-gutter-sm border-t border-light-outline-variant' }}">
                                    <span class="font-label text-label-sm text-light-secondary tabular-nums">
                                        {{ $item->published_at?->locale('id')->translatedFormat('d F Y') }}
                                    </span>
                                    <span class="font-title text-title-md text-light-on-surface">{{ $item->title }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="bg-light-primary-container text-light-on-primary-container rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
                    <h3 class="font-title text-title-md">Bantuan Layanan Akademik</h3>
                    <p class="font-body text-body-sm">
                        Kendala administrasi akademik dapat disampaikan ke Loket Akademik Lantai 1 atau melalui email humas@fk-nusantara.ac.id.
                    </p>
                </div>
            </aside>
        </div>
    </section>
@endsection
