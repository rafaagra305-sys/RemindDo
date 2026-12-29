@extends('layouts.app')

@section('title', 'Dashboard')
@section('header_title', 'Dashboard')

@section('header_actions')
  <a href="{{ url('/todos') }}" class="rd-btn-primary">
    <i data-lucide="list-todo" style="width:16px;height:16px;"></i>
    <span>Buka To-Do List</span>
  </a>
@endsection

@section('content')
  @php
    // Ganti dengan nama variabel asli dari controller kamu jika berbeda
    $kpiTotal   = $totalTugas ?? 0;
    $kpiAktif   = $aktif ?? 0;
    $kpiSelesai = $selesai ?? 0;
    $kpiOverdue = $overdue ?? 0;

    $cTinggi = $distribusi['tinggi'] ?? $tinggi ?? 0;
    $cSedang = $distribusi['sedang'] ?? $sedang ?? 0;
    $cRendah = $distribusi['rendah'] ?? $rendah ?? 0;
    $belumSelesai = $kpiAktif;
  @endphp

  {{-- Hero Greeting --}}
  <section class="rd-hero">
    <div>
      <h1 class="rd-serif">Halo, {{ Auth::user()->name ?? 'Rafa' }}!</h1>
      <p>Ringkasan tugasmu hari ini.</p>
    </div>
    <span class="rd-mono" style="color:var(--rd-text-muted);">
      {{ now()->translatedFormat('l, d M Y') }}
    </span>
  </section>

  {{-- 4 KPI Cards --}}
  <section class="rd-kpi-grid">
    <article class="rd-card">
      <div class="rd-kpi-label">
        <span>Total Tugas</span>
        <i data-lucide="layers" style="width:16px;height:16px;"></i>
      </div>
      <div class="rd-kpi-value">{{ $kpiTotal }}</div>
    </article>

    <article class="rd-card">
      <div class="rd-kpi-label">
        <span>Aktif</span>
        <i data-lucide="clock" style="width:16px;height:16px;color:var(--rd-accent-hover);"></i>
      </div>
      <div class="rd-kpi-value is-active">{{ $kpiAktif }}</div>
    </article>

    <article class="rd-card">
      <div class="rd-kpi-label">
        <span>Selesai</span>
        <i data-lucide="check-circle-2" style="width:16px;height:16px;color:var(--rd-accent-sage);"></i>
      </div>
      <div class="rd-kpi-value is-done">{{ $kpiSelesai }}</div>
    </article>

    <article class="rd-card">
      <div class="rd-kpi-label">
        <span>Overdue</span>
        <i data-lucide="alert-circle" style="width:16px;height:16px;color:var(--rd-accent-cta);"></i>
      </div>
      <div class="rd-kpi-value is-over">{{ $kpiOverdue }}</div>
    </article>
  </section>

  {{-- 2 Chart.js 2D Cards --}}
  <section class="rd-chart-grid">
    <article class="rd-card">
      <div class="rd-card-header">
        <h2 class="rd-card-title rd-serif">Distribusi Urgensi</h2>
        <span class="rd-mono" style="color:var(--rd-text-muted);">Tinggi · Sedang · Rendah</span>
      </div>
      <div class="rd-chart-wrap">
        <canvas id="urgencyChart"></canvas>
      </div>
    </article>

    <article class="rd-card">
      <div class="rd-card-header">
        <h2 class="rd-card-title rd-serif">Progres Tugas</h2>
        <span class="rd-mono" style="color:var(--rd-text-muted);">Selesai vs Belum</span>
      </div>
      <div class="rd-chart-wrap">
        <canvas id="progressChart"></canvas>
      </div>
    </article>
  </section>

  {{-- Tugas Mendesak Hari Ini --}}
  <section class="rd-card">
    <div class="rd-card-header">
      <h2 class="rd-card-title rd-serif">Tugas Mendesak Hari Ini</h2>
      <a href="{{ url('/todos') }}" class="rd-btn-secondary">Lihat Semua</a>
    </div>

    <div class="rd-task-list">
      @forelse($tugasMendesak ?? [] as $task)
        @php
          $level = strtolower($task->priority ?? $task->urgensi ?? 'tinggi');
          $badgeClass = match ($level) {
            'rendah', 'low' => 'rd-badge-rendah',
            'sedang', 'medium' => 'rd-badge-sedang',
            default => 'rd-badge-tinggi',
          };
        @endphp
        <div class="rd-task-item">
          <div>
            <h3 class="rd-task-title">{{ $task->title ?? $task->judul }}</h3>
            <div class="rd-task-meta">
              <span class="rd-mono">
                {{ isset($task->deadline) ? \Carbon\Carbon::parse($task->deadline)->format('d M Y, H:i') : 'Hari ini' }}
              </span>
              <span style="font-size:12.5px;">
                {{ !empty($task->reminder_at) ? 'Pengingat email aktif' : 'Belum ada pengingat email' }}
              </span>
            </div>
          </div>

          <div class="rd-task-actions">
            <span class="rd-badge {{ $badgeClass }}">{{ ucfirst($level) }}</span>
            <a href="{{ url('/todos') }}" class="rd-btn-secondary">Atur Pengingat</a>
          </div>
        </div>
      @empty
        <p style="margin:0;font-size:14px;color:var(--rd-text-muted);">
          Belum ada tugas mendesak untuk hari ini.
        </p>
      @endforelse
    </div>
  </section>
@endsection

@push('scripts')
<script>
  const urgencyData  = @json([$cTinggi, $cSedang, $cRendah]);
  const progressData = @json([$kpiSelesai, $belumSelesai]);

  function rdPalette() {
    const css = getComputedStyle(document.documentElement);
    return {
      heading: css.getPropertyValue('--rd-text-heading').trim(),
      body:    css.getPropertyValue('--rd-text-body').trim(),
      border:  css.getPropertyValue('--rd-border').trim(),
      cardBg:  css.getPropertyValue('--rd-bg-card').trim(),
      cta:     css.getPropertyValue('--rd-accent-cta').trim(),
      hover:   css.getPropertyValue('--rd-accent-hover').trim(),
      ochre:   css.getPropertyValue('--rd-accent-ochre').trim(),
      sage:    css.getPropertyValue('--rd-accent-sage').trim(),
    };
  }

  let urgencyChart, progressChart;

  function renderCharts() {
    const c = rdPalette();

    if (urgencyChart) urgencyChart.destroy();
    if (progressChart) progressChart.destroy();

    urgencyChart = new Chart(document.getElementById('urgencyChart'), {
      type: 'doughnut',
      data: {
        labels: ['Tinggi', 'Sedang', 'Rendah'],
        datasets: [{
          data: urgencyData,
          backgroundColor: [c.cta, c.ochre, c.sage],
          borderColor: c.cardBg,
          borderWidth: 3,
          hoverOffset: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '66%',
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              color: c.body,
              font: { family: 'Plus Jakarta Sans', size: 12.5 },
              usePointStyle: true,
              padding: 18
            }
          },
          tooltip: {
            backgroundColor: '#201409',
            titleColor: '#FAF6F0',
            bodyColor: '#E6D8C8',
            borderColor: '#56453A',
            borderWidth: 1,
            titleFont: { family: 'Plus Jakarta Sans' },
            bodyFont: { family: 'IBM Plex Mono' }
          }
        }
      }
    });

    progressChart = new Chart(document.getElementById('progressChart'), {
      type: 'bar',
      data: {
        labels: ['Selesai', 'Belum selesai'],
        datasets: [{
          label: 'Jumlah Tugas',
          data: progressData,
          backgroundColor: [c.sage, c.hover],
          borderRadius: 10,
          borderSkipped: false,
          maxBarThickness: 92
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          x: {
            grid: { display: false },
            ticks: {
              color: c.body,
              font: { family: 'Plus Jakarta Sans', size: 12.5 }
            }
          },
          y: {
            beginAtZero: true,
            ticks: {
              stepSize: 1,
              color: c.body,
              font: { family: 'IBM Plex Mono', size: 11.5 }
            },
            grid: { color: c.border }
          }
        },
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#201409',
            titleColor: '#FAF6F0',
            bodyColor: '#E6D8C8',
            borderColor: '#56453A',
            borderWidth: 1,
            titleFont: { family: 'Plus Jakarta Sans' },
            bodyFont: { family: 'IBM Plex Mono' }
          }
        }
      }
    });
  }

  renderCharts();
  window.addEventListener('rd-theme-changed', renderCharts);
</script>
@endpush