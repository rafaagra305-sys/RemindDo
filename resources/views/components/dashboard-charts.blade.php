@props(['stats' => []])

@php
    $levels = \App\Enums\UrgencyLevel::cases();
    $perUrgensi = $stats['per_urgensi'] ?? [];

    $urgencyChart = [
        'type' => 'doughnut',
        'labels' => array_map(fn ($level) => $level->label(), $levels),
        'values' => array_map(fn ($level) => (int) ($perUrgensi[$level->value] ?? 0), $levels),
        'colors' => ['#dc3545', '#ffc107', '#198754'], // sama dengan badge: merah, kuning, hijau
    ];

    $progressChart = [
        'type' => 'bar',
        'labels' => ['Selesai', 'Belum selesai'],
        'values' => [(int) ($stats['selesai'] ?? 0), (int) ($stats['aktif'] ?? 0)],
        'colors' => ['#198754', '#0d6efd'],
    ];

    $hasData = ($stats['total'] ?? 0) > 0;
@endphp

<div {{ $attributes->merge(['class' => 'row g-3']) }}>
    @foreach ([
        ['title' => 'Distribusi Urgensi', 'chart' => $urgencyChart],
        ['title' => 'Progres Tugas', 'chart' => $progressChart],
    ] as $item)
        <div class="col-md-6">
            <section class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h2 class="h6 fw-bold mb-0">{{ $item['title'] }}</h2>
                </div>
                <div class="card-body">
                    @if ($hasData)
                        <div style="height: 240px">
                            <canvas data-chart='@json($item['chart'])' role="img"
                                aria-label="{{ $item['title'] }}: {{ collect($item['chart']['labels'])->zip($item['chart']['values'])->map(fn ($p) => $p[0].' '.$p[1])->implode(', ') }}"></canvas>
                        </div>
                    @else
                        <p class="small text-muted mb-0">Belum ada tugas untuk ditampilkan.</p>
                    @endif
                </div>
            </section>
        </div>
    @endforeach
</div>

@once
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
        <script>
            document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
                const chart = JSON.parse(canvas.dataset.chart);
                new Chart(canvas, {
                    type: chart.type,
                    data: {
                        labels: chart.labels,
                        datasets: [{ data: chart.values, backgroundColor: chart.colors }],
                    },
                    options: {
                        maintainAspectRatio: false,
                        plugins: { legend: { display: chart.type === 'doughnut', position: 'bottom' } },
                        scales: chart.type === 'bar' ? { y: { beginAtZero: true, ticks: { precision: 0 } } } : {},
                    },
                });
            });
        </script>
    @endpush
@endonce
