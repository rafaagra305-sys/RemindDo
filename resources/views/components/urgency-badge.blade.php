@props(['level' => null])

@php
    $urgency = $level instanceof \App\Enums\UrgencyLevel
        ? $level
        : (\App\Enums\UrgencyLevel::tryFrom((string) $level) ?? \App\Enums\UrgencyLevel::default());

    // Class ditulis lengkap (bukan "bg-{$warna}-100") agar terdeteksi Tailwind.
    $colorClasses = match ($urgency) {
        \App\Enums\UrgencyLevel::High => 'bg-red-100 text-red-700 ring-red-600/20',
        \App\Enums\UrgencyLevel::Medium => 'bg-yellow-100 text-yellow-800 ring-yellow-600/20',
        \App\Enums\UrgencyLevel::Low => 'bg-green-100 text-green-700 ring-green-600/20',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {$colorClasses}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>
    {{ $urgency->label() }}
</span>
