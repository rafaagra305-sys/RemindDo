<!DOCTYPE html>
<html lang="id" data-theme="light" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RemindDo')</title>

    {{-- Terapkan tema sebelum render agar tidak kedip --}}
    <script>
        (function () {
            const saved = localStorage.getItem('rd-theme') || 'light';
            document.documentElement.setAttribute('data-theme', saved);
            document.documentElement.setAttribute('data-bs-theme', saved);
        })();
    </script>

    {{-- Google Fonts: Fraunces + Plus Jakarta Sans + IBM Plex Mono --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=IBM+Plex+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap 5.3.3 (tetap dimuat di atas reminddo-theme.css) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Tailwind tidak dimuat: class "collapse"-nya menyembunyikan navbar Bootstrap. --}}
    @vite(['resources/js/app.js'])

    {{-- Theme Earthy Brown --}}
    <link rel="stylesheet" href="{{ asset('css/reminddo-theme.css') }}">
    @stack('styles')
</head>
<body class="rd-body">

@php
    $defaultHeaderTitle = match (true) {
        request()->routeIs('dashboard') => 'Dashboard',
        request()->routeIs('tasks.create') => 'Tambah Tugas',
        request()->routeIs('tasks.edit') => 'Edit Tugas',
        request()->routeIs('tasks.*') => 'To-Do List',
        request()->routeIs('settings.notifications.*') => 'Notifikasi',
        default => 'RemindDo',
    };
@endphp

@auth
    <div class="rd-shell">
        <aside class="rd-sidebar" id="rdSidebar">
            <a href="{{ route('dashboard') }}" class="rd-brand">
                <span class="rd-brand-mark">
                    <i data-lucide="check-check" style="width:18px;height:18px;"></i>
                </span>
                <span class="rd-brand-name rd-serif rd-label-hide">RemindDo</span>
            </a>

            <nav class="rd-nav">
                <a href="{{ route('dashboard') }}"
                   class="rd-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i data-lucide="layout-dashboard"></i>
                    <span class="rd-label-hide">Dashboard</span>
                </a>

                <a href="{{ route('tasks.index') }}"
                   class="rd-nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                    <i data-lucide="list-todo"></i>
                    <span class="rd-label-hide">To-Do List</span>
                </a>

                <a href="{{ route('settings.notifications.edit') }}"
                   class="rd-nav-link {{ request()->routeIs('settings.notifications.*') ? 'active' : '' }}">
                    <i data-lucide="bell"></i>
                    <span class="rd-label-hide">Notifikasi</span>
                </a>
            </nav>

            <div class="rd-sidebar-footer">
                <div class="rd-user-box">
                    <span class="rd-avatar">{{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                    <div class="rd-label-hide" style="min-width:0;">
                        <div class="rd-user-name">{{ Auth::user()->name }}</div>
                        <div class="rd-mono" style="color:var(--rd-text-muted);">Akun Aktif</div>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="rd-logout-btn">
                        <i data-lucide="log-out" style="width:15px;height:15px;"></i>
                        <span class="rd-label-hide">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="rd-backdrop" id="rdBackdrop"></div>

        <div class="rd-main">
            <header class="rd-topbar">
                <div class="rd-topbar-left">
                    <button type="button" class="rd-icon-btn" id="rdToggleSidebar" aria-label="Toggle sidebar">
                        <i data-lucide="panel-left" style="width:17px;height:17px;"></i>
                    </button>
                    <span class="rd-serif" style="font-size:18px;font-weight:600;">
                        @yield('header_title', $defaultHeaderTitle)
                    </span>
                </div>

                <div class="rd-topbar-right">
                    <button type="button" class="rd-icon-btn" id="rdThemeBtn" title="Ganti Tema">
                        <i data-lucide="moon" style="width:17px;height:17px;"></i>
                    </button>
                    @yield('header_actions')
                </div>
            </header>

            <main class="rd-content">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
@else
    <div class="rd-guest-shell">
        <header class="rd-guest-topbar">
            <a href="{{ route('login') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none">
                <span class="rd-brand-mark">
                    <i data-lucide="check-check" style="width:18px;height:18px;"></i>
                </span>
                <span class="rd-brand-name rd-serif">RemindDo</span>
            </a>
            <button type="button" class="rd-icon-btn" id="rdThemeBtn" title="Ganti Tema">
                <i data-lucide="moon" style="width:17px;height:17px;"></i>
            </button>
        </header>

        <main class="rd-guest-main container">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4 mx-auto" style="max-width:460px;" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    const sidebar  = document.getElementById('rdSidebar');
    const backdrop = document.getElementById('rdBackdrop');
    const themeBtn = document.getElementById('rdThemeBtn');

    function syncThemeIcon() {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        if (themeBtn) {
            themeBtn.innerHTML = `<i data-lucide="${isDark ? 'sun' : 'moon'}" style="width:17px;height:17px;"></i>`;
        }
        lucide.createIcons();
    }

    document.getElementById('rdToggleSidebar')?.addEventListener('click', () => {
        if (window.innerWidth <= 900) {
            sidebar?.classList.toggle('mobile-open');
            backdrop?.classList.toggle('show');
        } else {
            sidebar?.classList.toggle('collapsed');
        }
    });

    backdrop?.addEventListener('click', () => {
        sidebar?.classList.remove('mobile-open');
        backdrop?.classList.remove('show');
    });

    themeBtn?.addEventListener('click', () => {
        const next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        document.documentElement.setAttribute('data-bs-theme', next);
        localStorage.setItem('rd-theme', next);
        syncThemeIcon();
        window.dispatchEvent(new CustomEvent('rd-theme-changed', { detail: { theme: next } }));
    });

    syncThemeIcon();
</script>
@stack('scripts')
</body>
</html>