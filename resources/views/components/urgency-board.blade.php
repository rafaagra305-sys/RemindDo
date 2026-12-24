@props(['tasks' => []])

@php
    // Kelompokkan tugas per level. Bisa menerima model Task maupun array (data dummy).
    $grouped = collect($tasks)->groupBy(function ($task) {
        // Model Task punya effective_urgency (auto-escalate); data dummy cukup urgency_level.
        $level = data_get($task, 'effective_urgency') ?? data_get($task, 'urgency_level');

        return ($level instanceof \App\Enums\UrgencyLevel
            ? $level
            : (\App\Enums\UrgencyLevel::tryFrom((string) $level) ?? \App\Enums\UrgencyLevel::default()))->value;
    });
@endphp

<div {{ $attributes->merge(['class' => 'row g-3']) }}>
    @foreach (\App\Enums\UrgencyLevel::cases() as $level)
        @php($items = $grouped->get($level->value, collect()))

        <div class="col-md-4">
            <section aria-labelledby="urgency-col-{{ $level->value }}" class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h3 id="urgency-col-{{ $level->value }}" class="h6 mb-0"><x-urgency-badge :level="$level" /></h3>
                    <span class="small text-muted">{{ $items->count() }} tugas</span>
                </div>

                <ul class="list-group list-group-flush">
                    @forelse ($items as $task)
                        @php($isDone = data_get($task, 'status') === 'done')
                        <li class="list-group-item">
                            <div class="fw-semibold {{ $isDone ? 'text-decoration-line-through text-muted' : '' }}">{{ data_get($task, 'title') }}</div>
                            @if (data_get($task, 'deadline'))
                                <div class="small text-muted">
                                    Deadline: {{ \Illuminate\Support\Carbon::parse(data_get($task, 'deadline'))->format('d M Y, H:i') }}
                                </div>
                            @endif
                        </li>
                    @empty
                        <li class="list-group-item small text-muted">Tidak ada tugas.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    @endforeach
</div>
