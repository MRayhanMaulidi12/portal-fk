@extends('layouts.public')

@section('title', 'Program Studi - Portal Fakultas Kedokteran')

@section('content')
    @include('partials.page-header', [
        'breadcrumbs' => [
            'Beranda' => route('home'),
            'Program Studi' => null,
        ],
        'title' => 'Daftar Program Studi',
        'subtitle' => 'Jalur pendidikan sarjana, profesi dokter, pascasarjana, dan spesialis yang terakreditasi unggul untuk membentuk tenaga medis dan peneliti profesional.',
    ])

    <section class="bg-light-surface py-section">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-page-margin flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            @if ($studyPrograms->isEmpty())
                <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg text-center font-body text-body-md text-light-on-surface-variant">
                    Belum ada program studi yang tersedia.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($studyPrograms as $studyProgram)
                        <article class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col justify-between gap-gutter-md h-full">
                            <div class="flex flex-col gap-gutter-sm">
                                <header class="flex flex-col gap-gutter-xs">
                                    <div class="flex flex-wrap items-center gap-gutter-sm">
                                        <span class="inline-flex items-center bg-light-primary-container text-light-on-primary-container px-2.5 py-0.5 rounded-full font-label text-label-sm">{{ $studyProgram->degree }}</span>
                                    </div>
                                    <h2 class="font-title text-title-md lg:text-title-lg text-light-on-surface pt-gutter-xs">
                                        {{ $studyProgram->name }}
                                    </h2>
                                </header>
                                <p class="font-body text-body-sm lg:text-body-md text-light-on-surface-variant text-pretty">
                                    {{ $studyProgram->description }}
                                </p>
                            </div>
                            <footer>
                                <a
                                    href="{{ route('study-programs.show', $studyProgram) }}"
                                    class="inline-flex items-center justify-center gap-gutter-xs bg-light-primary text-light-on-primary px-gutter-md py-2.5 min-h-[44px] rounded font-label text-label-md hover:opacity-95 transition-colors w-full"
                                >
                                    Lihat Detail Program
                                </a>
                            </footer>
                        </article>
                    @endforeach
                </div>

                @include('partials.pagination', ['paginator' => $studyPrograms, 'itemLabel' => 'program studi'])
            @endif
        </div>
    </section>
@endsection
