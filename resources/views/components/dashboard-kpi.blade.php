@props(['stats' => []])

@php
    $cards = [
        ['label' => 'Total Tugas', 'value' => $stats['total'] ?? 0, 'color' => 'text-body'],
        ['label' => 'Aktif', 'value' => $stats['aktif'] ?? 0, 'color' => 'text-primary'],
        ['label' => 'Selesai', 'value' => $stats['selesai'] ?? 0, 'color' => 'text-success'],
        ['label' => 'Overdue', 'value' => $stats['overdue'] ?? 0, 'color' => 'text-danger'],
    ];
@endphp

<div {{ $attributes->merge(['class' => 'row g-3']) }}>
    @foreach ($cards as $card)
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted">{{ $card['label'] }}</div>
                    <div class="fs-2 fw-bold {{ $card['color'] }}">{{ $card['value'] }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>
