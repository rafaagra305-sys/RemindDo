@props(['tasks' => []])

@php
    // Kelompokkan tugas per level. Bisa menerima model Task maupun array (data dummy).
    $grouped = collect($tasks)->groupBy(function ($task) {
        $level = data_get($task, 'urgency_level');

        return ($level instanceof \App\Enums\UrgencyLevel
            ? $level
            : (\App\Enums\UrgencyLevel::tryFrom((string) $level) ?? \App\Enums\UrgencyLevel::default()))->value;
    });
@endphp

<div {{ $attributes->merge(['class' => 'grid gap-4 md:grid-cols-3']) }}>
    @foreach (\App\Enums\UrgencyLevel::cases() as $level)
        @php($items = $grouped->get($level->value, collect()))

        <section aria-labelledby="urgency-col-{{ $level->value }}" class="rounded-lg bg-gray-50 p-3">
            <h3 id="urgency-col-{{ $level->value }}" class="mb-3 flex items-center justify-between">
                <x-urgency-badge :level="$level" />
                <span class="text-xs text-gray-500">{{ $items->count() }} tugas</span>
            </h3>

            <ul class="space-y-2">
                @forelse ($items as $task)
                    <li class="rounded-md bg-white p-3 shadow-sm ring-1 ring-gray-200">
                        <p class="text-sm font-medium text-gray-900">{{ data_get($task, 'judul') }}</p>
                        @if (data_get($task, 'deadline'))
                            <p class="mt-1 text-xs text-gray-500">
                                Deadline: {{ \Illuminate\Support\Carbon::parse(data_get($task, 'deadline'))->format('d M Y, H:i') }}
                            </p>
                        @endif
                    </li>
                @empty
                    <li class="text-xs text-gray-400">Tidak ada tugas.</li>
                @endforelse
            </ul>
        </section>
    @endforeach
</div>
