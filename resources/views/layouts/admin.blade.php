@extends('layouts.app')

@section('content')
    <div class="admin-shell">
        <aside class="admin-sidebar" id="admin-sidebar">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
                <span class="brand-mark">
                    <span class="material-symbols-outlined" aria-hidden="true">school</span>
                </span>
                <span class="brand-text">
                    <span class="brand-title">Portal Admin</span>
                    <span class="brand-subtitle">Fakultas Kedokteran</span>
                </span>
            </a>

            <nav class="sidebar-nav" aria-label="Menu admin">
                <a href="{{ route('admin.news.index') }}" class="nav-link {{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined" aria-hidden="true">newspaper</span>
                    <span>Berita</span>
                </a>
                <a href="{{ route('admin.announcements.index') }}" class="nav-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined" aria-hidden="true">campaign</span>
                    <span>Pengumuman</span>
                </a>

                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.study-programs.index') }}" class="nav-link {{ request()->routeIs('admin.study-programs.*') ? 'active' : '' }}">
                        <span class="material-symbols-outlined" aria-hidden="true">menu_book</span>
                        <span>Program Studi</span>
                    </a>
                    <a href="{{ route('admin.facilities.index') }}" class="nav-link {{ request()->routeIs('admin.facilities.*') ? 'active' : '' }}">
                        <span class="material-symbols-outlined" aria-hidden="true">apartment</span>
                        <span>Fasilitas</span>
                    </a>
                    <a href="{{ route('admin.webinars.index') }}" class="nav-link {{ request()->routeIs('admin.webinars.*') ? 'active' : '' }}">
                        <span class="material-symbols-outlined" aria-hidden="true">videocam</span>
                        <span>Webinar</span>
                    </a>
                    <a href="{{ route('admin.profile.edit') }}" class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                        <span class="material-symbols-outlined" aria-hidden="true">account_balance</span>
                        <span>Profil Fakultas</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <span class="material-symbols-outlined" aria-hidden="true">group</span>
                        <span>Pengguna</span>
                    </a>
                @endif

                <div class="nav-footer">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-link nav-logout">
                            <span class="material-symbols-outlined" aria-hidden="true">logout</span>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div class="topbar-left">
                    <button
                        type="button"
                        class="menu-toggle"
                        id="menu-toggle"
                        aria-label="Buka menu admin"
                        aria-expanded="false"
                        aria-controls="admin-sidebar"
                    >
                        <span class="material-symbols-outlined" aria-hidden="true">menu</span>
                    </button>
                    <h1 class="topbar-title">@yield('page-title', 'Dashboard Admin')</h1>
                </div>

                <div class="topbar-actions">
                    @yield('header-actions')
                    <span class="badge {{ auth()->user()->isAdmin() ? 'badge-gold' : 'badge-green' }}">
                        {{ auth()->user()->isAdmin() ? 'Admin' : 'Editor' }}
                    </span>
                    <span class="topbar-user">{{ auth()->user()->name }}</span>
                </div>
            </header>

            <main class="admin-content">
                @include('admin.partials.flash')
                @yield('admin-content')
            </main>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var toggle = document.getElementById('menu-toggle');
            var sidebar = document.getElementById('admin-sidebar');

            if (!toggle || !sidebar) {
                return;
            }

            toggle.addEventListener('click', function () {
                var isOpen = sidebar.classList.toggle('open');
                toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    sidebar.classList.remove('open');
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });
        })();
    </script>
@endpush
