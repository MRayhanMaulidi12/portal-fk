@extends('layouts.public')

@section('title', $studyProgram->name.' - Portal Fakultas Kedokteran')

@section('content')
    @include('partials.page-header', [
        'breadcrumbs' => [
            'Beranda' => route('home'),
            'Program Studi' => route('study-programs.index'),
            $studyProgram->name => null,
        ],
        'title' => 'Program Studi '.$studyProgram->name,
    ])

    <section class="bg-light-surface py-section">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl">
            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-sm">
                    <span class="inline-flex self-start items-center bg-light-primary-container text-light-on-primary-container px-3 py-1 rounded-full font-label text-label-sm">
                        Jenjang: {{ $studyProgram->degree }}
                    </span>
                    <h2 class="font-headline text-headline-md text-light-on-surface">Deskripsi Program Studi</h2>
                    <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant text-pretty whitespace-pre-line">
                        {{ $studyProgram->description }}
                    </p>
                </div>

                <div class="pt-gutter-md border-t border-light-outline-variant">
                    <a href="{{ route('study-programs.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Daftar Program Studi</span>
                    </a>
                </div>
            </div>

            @if ($others->isNotEmpty())
                <aside class="lg:col-span-4">
                    <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                        <h2 class="font-title text-title-lg text-light-on-surface">Program Studi Lainnya</h2>
                        <div class="flex flex-col gap-gutter-md border-t border-light-outline-variant pt-gutter-md">
                            @foreach ($others as $other)
                                <a href="{{ route('study-programs.show', $other) }}" class="flex flex-col gap-gutter-xs hover:text-light-primary {{ $loop->first ? '' : 'pt-gutter-sm border-t border-light-outline-variant' }}">
                                    <span class="font-label text-label-sm text-light-secondary">{{ $other->degree }}</span>
                                    <span class="font-title text-title-md text-light-on-surface">{{ $other->name }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </aside>
            @endif
        </div>
    </section>
@endsection
