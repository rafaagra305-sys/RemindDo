@props(['tasks' => [], 'now' => null, 'reminders' => null])

@php
    $now = $now ? \Illuminate\Support\Carbon::parse($now) : now();
@endphp

<section {{ $attributes->merge(['class' => 'card border-0 shadow-sm']) }}>
    <div class="card-header bg-white">
        <h2 class="h6 fw-bold mb-0">Tugas Mendesak Hari Ini</h2>
    </div>

    <ul class="list-group list-group-flush">
        @forelse ($tasks as $task)
            @php
                $deadline = \Illuminate\Support\Carbon::parse(data_get($task, 'deadline'));
                $overdue = $deadline->lessThan($now);
            @endphp
            <li class="list-group-item d-flex justify-content-between align-items-center gap-3">
                <div>
                    <div class="fw-semibold">{{ data_get($task, 'title') }}</div>
                    <div class="small {{ $overdue ? 'text-danger' : 'text-muted' }}">
                        {{ $overdue ? 'Terlambat' : 'Hari ini' }} · {{ $deadline->format('d M Y, H:i') }}
                    </div>
                    @if (! is_null($reminders))
                        @php($nextReminder = $reminders[data_get($task, 'id')] ?? null)
                        <div class="small {{ $nextReminder ? 'text-primary' : 'text-muted' }}">
                            @if ($nextReminder)
                                <span aria-hidden="true">&#128276;</span> Pengingat email: {{ \Illuminate\Support\Carbon::parse($nextReminder)->format('d M Y, H:i') }}
                            @else
                                Belum ada pengingat email
                            @endif
                        </div>
                    @endif
                </div>
                <x-urgency-badge :level="data_get($task, 'effective_urgency') ?? data_get($task, 'urgency_level')" />
            </li>
        @empty
            <li class="list-group-item small text-muted">Tidak ada tugas mendesak.</li>
        @endforelse
    </ul>
</section>
