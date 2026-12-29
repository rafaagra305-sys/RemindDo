<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Dashboard') — RemindDo</title>

  {{-- Terapkan tema lebih awal agar tidak kedip putih saat mode gelap --}}
  <script>
    (function () {
      const saved = localStorage.getItem('rd-theme') || 'light';
      document.documentElement.setAttribute('data-theme', saved);
    })();
  </script>

  {{-- Google Fonts: Fraunces + Plus Jakarta Sans + IBM Plex Mono --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=IBM+Plex+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  {{-- Stylesheet RemindDo Earthy Brown --}}
  <link rel="stylesheet" href="{{ asset('css/reminddo-theme.css') }}">
  @stack('styles')
</head>
<body class="rd-body">

<div class="rd-shell">
  {{-- Sidebar --}}
  <aside class="rd-sidebar" id="rdSidebar">
    <a href="{{ url('/dashboard') }}" class="rd-brand">
      <span class="rd-brand-mark">
        <i data-lucide="check-check" style="width:18px;height:18px;"></i>
      </span>
      <span class="rd-brand-name rd-serif rd-label-hide">RemindDo</span>
    </a>

    <nav class="rd-nav">
      {{-- Sesuaikan request()->is(...) atau routeIs(...) dengan routes/web.php --}}
      <a href="{{ url('/dashboard') }}"
         class="rd-nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
        <i data-lucide="layout-dashboard"></i>
        <span class="rd-label-hide">Dashboard</span>
      </a>

      <a href="{{ url('/todos') }}"
         class="rd-nav-link {{ request()->is('todos*') || request()->is('tasks*') ? 'active' : '' }}">
        <i data-lucide="list-todo"></i>
        <span class="rd-label-hide">To-Do List</span>
      </a>

      <a href="{{ url('/notifications') }}"
         class="rd-nav-link {{ request()->is('notifications*') || request()->is('notifikasi*') ? 'active' : '' }}">
        <i data-lucide="bell"></i>
        <span class="rd-label-hide">Notifikasi</span>
        @if(($unreadNotifications ?? 0) > 0)
          <span class="rd-nav-badge rd-label-hide">{{ $unreadNotifications }}</span>
        @endif
      </a>
    </nav>

    <div class="rd-sidebar-footer">
      @auth
        <div class="rd-user-box">
          <span class="rd-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
          <div class="rd-label-hide" style="min-width:0;">
            <div class="rd-user-name">{{ Auth::user()->name }}</div>
            <div class="rd-mono" style="color:var(--rd-text-muted);">Akun Aktif</div>
          </div>
        </div>

        <form method="POST" action="{{ Route::has('logout') ? route('logout') : url('/logout') }}">
          @csrf
          <button type="submit" class="rd-logout-btn">
            <i data-lucide="log-out" style="width:15px;height:15px;"></i>
            <span class="rd-label-hide">Logout</span>
          </button>
        </form>
      @endauth
    </div>
  </aside>

  <div class="rd-backdrop" id="rdBackdrop"></div>

  {{-- Main Content --}}
  <div class="rd-main">
    <header class="rd-topbar">
      <div class="rd-topbar-left">
        <button type="button" class="rd-icon-btn" id="rdToggleSidebar" aria-label="Toggle sidebar">
          <i data-lucide="panel-left" style="width:17px;height:17px;"></i>
        </button>
        <span class="rd-serif" style="font-size:17px;font-weight:600;">
          @yield('header_title', 'Dashboard')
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
      @yield('content')
    </main>
  </div>
</div>

{{-- Icons & Chart.js 2D --}}
<script src="https://unpkg.com/lucide@latest"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const sidebar  = document.getElementById('rdSidebar');
  const backdrop = document.getElementById('rdBackdrop');
  const themeBtn = document.getElementById('rdThemeBtn');

  function syncThemeIcon() {
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    themeBtn.innerHTML = `<i data-lucide="${isDark ? 'sun' : 'moon'}" style="width:17px;height:17px;"></i>`;
    lucide.createIcons();
  }

  document.getElementById('rdToggleSidebar').addEventListener('click', () => {
    if (window.innerWidth <= 900) {
      sidebar.classList.toggle('mobile-open');
      backdrop.classList.toggle('show');
    } else {
      sidebar.classList.toggle('collapsed');
    }
  });

  backdrop.addEventListener('click', () => {
    sidebar.classList.remove('mobile-open');
    backdrop.classList.remove('show');
  });

  themeBtn.addEventListener('click', () => {
    const next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    localStorage.setItem('rd-theme', next);
    syncThemeIcon();
    window.dispatchEvent(new CustomEvent('rd-theme-changed'));
  });

  syncThemeIcon();
</script>
@stack('scripts')
</body>
</html>