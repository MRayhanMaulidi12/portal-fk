<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Fakultas Kedokteran')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col" x-data="{ open: false }">
        @php
            $navItems = [
                ['label' => 'Beranda', 'route' => 'home', 'pattern' => 'home'],
                ['label' => 'Visi & Misi', 'route' => 'visi-misi', 'pattern' => 'visi-misi'],
                ['label' => 'Program Studi', 'route' => 'study-programs.index', 'pattern' => 'study-programs.*'],
                ['label' => 'Fasilitas', 'route' => 'facilities.index', 'pattern' => 'facilities.*'],
                ['label' => 'Berita', 'route' => 'news.index', 'pattern' => 'news.*'],
                ['label' => 'Pengumuman', 'route' => 'announcements.index', 'pattern' => 'announcements.*'],
                ['label' => 'Webinar', 'route' => 'webinars.index', 'pattern' => 'webinars.*'],
            ];
            $entryUrl = auth()->check() ? route('admin.dashboard') : route('login');
            $entryLabel = auth()->check() ? 'Dashboard' : 'Masuk';
        @endphp

        <header class="sticky top-0 z-30 bg-light-primary text-light-on-primary border-b-2 border-gold">
            <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-page-margin h-16 lg:h-[72px] flex items-center justify-between gap-gutter-sm lg:gap-gutter-lg">
                <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm min-w-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold rounded">
                    <span class="w-9 h-9 lg:w-10 lg:h-10 rounded bg-gold-soft text-on-gold-soft flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-lg lg:text-headline-md" aria-hidden="true">school</span>
                    </span>
                    <span class="flex flex-col min-w-0">
                        <span class="font-title text-title-md text-light-on-primary leading-tight">Fakultas Kedokteran</span>
                        <span class="font-label text-label-sm text-light-primary-container">Universitas Nusantara</span>
                    </span>
                </a>

                <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-gutter-lg">
                    @foreach ($navItems as $item)
                        @php $isActive = request()->routeIs($item['pattern']); @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            class="font-label text-label-md py-1 transition-colors {{ $isActive ? 'text-light-secondary-container border-b-2 border-gold' : 'text-light-on-primary hover:text-light-secondary-container' }}"
                            @if ($isActive) aria-current="page" @endif
                        >{{ $item['label'] }}</a>
                    @endforeach
                </nav>

                <a
                    href="{{ $entryUrl }}"
                    class="hidden lg:inline-flex items-center gap-gutter-xs bg-light-secondary-container text-light-on-secondary-container px-3 lg:px-gutter-md py-2 rounded font-label text-label-md hover:opacity-95 transition-opacity shrink-0"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                    <span>{{ $entryLabel }}</span>
                </a>

                <button
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-controls="mobile-nav-drawer"
                    aria-label="Buka menu navigasi"
                    class="lg:hidden inline-flex items-center justify-center w-11 h-11 min-h-[44px] rounded bg-light-on-primary/10 text-light-on-primary hover:bg-light-on-primary/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold transition-colors"
                >
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">menu</span>
                </button>
            </div>

            <nav
                id="mobile-nav-drawer"
                aria-label="Menu navigasi mobile"
                x-show="open"
                x-cloak
                class="lg:hidden bg-light-primary border-t border-light-on-primary/15 px-gutter-md py-gutter-md flex flex-col gap-gutter-sm"
            >
                @foreach ($navItems as $item)
                    @php $isActive = request()->routeIs($item['pattern']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        class="font-label text-label-lg py-1.5 {{ $isActive ? 'text-light-secondary-container' : 'text-light-on-primary' }}"
                        @if ($isActive) aria-current="page" @endif
                    >{{ $item['label'] }}</a>
                @endforeach
                <a
                    href="{{ $entryUrl }}"
                    class="mt-gutter-xs inline-flex items-center justify-center gap-gutter-xs bg-light-secondary-container text-light-on-secondary-container px-gutter-md py-2.5 min-h-[44px] rounded font-label text-label-md"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                    <span>{{ $entryLabel }}</span>
                </a>
            </nav>
        </header>

        <main class="flex-1">
            @yield('content')
        </main>

        <footer class="bg-light-primary text-light-on-primary border-t-4 border-gold">
            <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-page-margin py-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl">
                <div class="lg:col-span-5 flex flex-col gap-gutter-sm">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-headline-md text-light-secondary-container" aria-hidden="true">school</span>
                        <span class="font-title text-title-lg text-light-on-primary">Fakultas Kedokteran</span>
                    </div>
                    <p class="font-body text-body-md text-light-primary-container max-w-prose">
                        Universitas Nusantara • Gedung Pendidikan Kedokteran Terpadu, Jl. Kesehatan Raya No. 12, Yogyakarta 55281.
                    </p>
                </div>

                <div class="lg:col-span-3 flex flex-col gap-gutter-sm">
                    <h3 class="font-label text-label-lg text-light-secondary-container">Tautan Publik</h3>
                    <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-primary">
                        <li><a href="{{ route('visi-misi') }}" class="hover:underline">Visi dan Misi</a></li>
                        <li><a href="{{ route('study-programs.index') }}" class="hover:underline">Program Studi</a></li>
                        <li><a href="{{ route('facilities.index') }}" class="hover:underline">Fasilitas Kampus</a></li>
                        <li><a href="{{ route('webinars.index') }}" class="hover:underline">Kalender Webinar</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-4 flex flex-col gap-gutter-sm">
                    <h3 class="font-label text-label-lg text-light-secondary-container">Kontak Akademik</h3>
                    <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-primary">
                        <li class="flex items-center gap-gutter-sm">
                            <span class="material-symbols-outlined text-title-md text-light-secondary-container" aria-hidden="true">mail</span>
                            <span>humas@fk-nusantara.ac.id</span>
                        </li>
                        <li class="flex items-center gap-gutter-sm">
                            <span class="material-symbols-outlined text-title-md text-light-secondary-container" aria-hidden="true">call</span>
                            <span class="tabular-nums">(0274) 551-2090</span>
                        </li>
                        <li class="flex items-center gap-gutter-sm">
                            <span class="material-symbols-outlined text-title-md text-light-secondary-container" aria-hidden="true">schedule</span>
                            <span>Senin – Jumat, 08.00 – 16.00 WIB</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-light-on-primary/20">
                <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-page-margin py-gutter-md flex items-center justify-between gap-gutter-md font-body text-body-sm text-light-primary-container">
                    <span>{{ $siteFooter ?? '© 2026 Fakultas Kedokteran Universitas Nusantara. Seluruh hak cipta dilindungi.' }}</span>
                </div>
            </div>
        </footer>
    </div>
    @stack('scripts')
</body>
</html>
