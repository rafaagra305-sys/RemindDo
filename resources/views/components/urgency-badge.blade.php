@props(['level' => null])

@php
    $urgency = $level instanceof \App\Enums\UrgencyLevel
        ? $level
        : (\App\Enums\UrgencyLevel::tryFrom((string) $level) ?? \App\Enums\UrgencyLevel::default());

    // Merah = Tinggi, Kuning = Sedang, Hijau = Rendah (class Bootstrap 5).
    $colorClass = match ($urgency) {
        \App\Enums\UrgencyLevel::High => 'text-bg-danger',
        \App\Enums\UrgencyLevel::Medium => 'text-bg-warning',
        \App\Enums\UrgencyLevel::Low => 'text-bg-success',
    };
@endphp

<span {{ $attributes->merge(['class' => "badge rounded-pill {$colorClass}"]) }}>{{ $urgency->label() }}</span>
