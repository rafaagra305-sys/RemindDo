@extends('layouts.app')

@section('title', 'To-Do List - RemindDo')
@section('header_title', 'To-Do List')

@section('header_actions')
    <a href="{{ route('tasks.create') }}" class="rd-btn-primary">
        <i data-lucide="plus" style="width:16px;height:16px;"></i>
        <span>Tambah Tugas</span>
    </a>
@endsection

@section('content')
<section class="rd-hero">
    <div>
        <h1 class="rd-serif">Daftar Tugas Saya</h1>
        <p>Kelola prioritas, deadline, dan status semua tugasmu di satu tempat.</p>
    </div>
</section>

<form action="{{ route('tasks.index') }}" method="GET" class="rd-card mb-3">
    <div class="card-body p-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-3">
                <input type="text" name="search" value="{{ request('search') }}"
                    class="form-control form-control-sm" placeholder="Cari tugas...">
            </div>
            <div class="col-6 col-md-2">
                <select name="urgency" class="form-select form-select-sm">
                    <option value="">Semua Urgensi</option>
                    <option value="high" {{ request('urgency') === 'high' ? 'selected' : '' }}>High</option>
                    <option value="medium" {{ request('urgency') === 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="low" {{ request('urgency') === 'low' ? 'selected' : '' }}>Low</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="todo" {{ request('status') === 'todo' ? 'selected' : '' }}>To Do</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="done" {{ request('status') === 'done' ? 'selected' : '' }}>Done</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="sort" class="form-select form-select-sm">
                    <option value="default" {{ request('sort', 'default') === 'default' ? 'selected' : '' }}>Urut: Default (Status & Deadline)</option>
                    <option value="deadline_asc" {{ request('sort') === 'deadline_asc' ? 'selected' : '' }}>Deadline Terdekat</option>
                    <option value="deadline_desc" {{ request('sort') === 'deadline_desc' ? 'selected' : '' }}>Deadline Terlama</option>
                    <option value="urgency_desc" {{ request('sort') === 'urgency_desc' ? 'selected' : '' }}>Urgensi Tertinggi</option>
                    <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Terbaru Dibuat</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Terapkan</button>
                <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="rd-pill-group" role="group" aria-label="Filter urgensi">
        <a href="{{ request()->fullUrlWithQuery(['urgency' => null]) }}"
            class="rd-pill {{ request('urgency') ? '' : 'active-soft' }}"
            @if (! request('urgency')) aria-current="true" @endif>Semua</a>
        @foreach (\App\Enums\UrgencyLevel::cases() as $level)
            <a href="{{ request()->fullUrlWithQuery(['urgency' => $level->value]) }}"
                class="rd-pill {{ request('urgency') === $level->value ? 'active-soft' : '' }}"
                @if (request('urgency') === $level->value) aria-current="true" @endif>{{ $level->label() }}</a>
        @endforeach
    </div>

    <div class="rd-pill-group" role="group" aria-label="Mode tampilan">
        <a href="{{ request()->fullUrlWithQuery(['view' => null]) }}"
            class="rd-pill {{ $view === 'list' ? 'active' : '' }}"
            @if ($view === 'list') aria-current="true" @endif>Daftar</a>
        <a href="{{ request()->fullUrlWithQuery(['view' => 'board']) }}"
            class="rd-pill {{ $view === 'board' ? 'active' : '' }}"
            @if ($view === 'board') aria-current="true" @endif>Board</a>
    </div>
</div>

@if ($view === 'board')
    <x-urgency-board :tasks="$tasks" />
@else
<div class="rd-card overflow-hidden">
    @if ($tasks->isEmpty())
        <div class="p-5 text-center" style="color:var(--rd-text-muted);font-size:14px;">
            Belum ada tugas. Klik <strong>+ Tambah Tugas</strong> untuk mulai!
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 rd-task-table">
                <thead>
                    <tr>
                        <th class="ps-4" style="width: 60px;">Done</th>
                        <th>Tugas</th>
                        <th>Urgensi</th>
                        <th>Status</th>
                        <th>Deadline</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tasks as $task)
                        @php $isDone = $task->status === 'done'; @endphp
                        <tr class="{{ $isDone ? 'is-done' : '' }}">
                            <td class="ps-4">
                                <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="checkbox" class="form-check-input"
                                        onchange="this.form.submit()"
                                        {{ $isDone ? 'checked' : '' }}>
                                </form>
                            </td>
                            <td>
                                <div class="fw-semibold {{ $isDone ? 'text-decoration-line-through' : '' }}"
                                     style="color:var(--rd-text-heading);">
                                    {{ $task->title }}
                                </div>
                                @if ($task->description)
                                    <div class="small" style="color:var(--rd-text-muted);">{{ $task->description }}</div>
                                @endif
                                @if ($task->attachment_path)
                                    <div class="mt-1">
                                        <a href="{{ route('tasks.attachment.download', $task) }}"
                                           class="rd-badge rd-badge-todo text-decoration-none d-inline-flex align-items-center gap-1"
                                           title="Unduh {{ $task->attachment_name }}">
                                            <i data-lucide="paperclip" style="width:12px;height:12px;"></i>
                                            <span>{{ \Illuminate\Support\Str::limit($task->attachment_name, 26) }}</span>
                                        </a>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <x-urgency-badge :level="$task->effective_urgency" />
                                @if ($task->effective_urgency->value !== $task->urgency_level)
                                    <div class="rd-mono mt-1" style="color:var(--rd-text-muted);font-size:10.5px;">
                                        Naik otomatis (&lt; 24 jam)
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if ($task->status === 'done')
                                    <span class="rd-badge rd-badge-done">Done</span>
                                @elseif ($task->status === 'in_progress')
                                    <span class="rd-badge rd-badge-progress">In Progress</span>
                                @else
                                    <span class="rd-badge rd-badge-todo">To Do</span>
                                @endif
                            </td>
                            <td>
                                @if ($task->deadline)
                                    @php
                                        $isOverdue = !$isDone && $task->deadline->isPast();
                                        $isToday = !$isDone && $task->deadline->isToday();
                                    @endphp
                                    <div class="rd-mono {{ $isOverdue ? 'fw-semibold' : '' }}"
                                         style="color:{{ $isOverdue ? 'var(--rd-accent-cta)' : 'var(--rd-text-body)' }};">
                                        {{ $task->deadline->format('d M Y, H:i') }}
                                    </div>
                                    @if ($isOverdue)
                                        <span class="rd-badge rd-badge-overdue mt-1">Terlambat</span>
                                    @elseif ($isToday)
                                        <span class="rd-badge rd-badge-today mt-1">Hari Ini</span>
                                    @endif
                                @else
                                    <span class="rd-mono" style="color:var(--rd-text-muted);">-</span>
                                @endif
                            </td>
                            <td class="text-end pe-4 rd-actions-cell">
                                <div class="d-inline-flex align-items-center gap-1 flex-nowrap">
                                    <form action="{{ route('tasks.status', $task) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm rd-status-select" onchange="this.form.submit()">
                                            <option value="todo" {{ $task->status === 'todo' ? 'selected' : '' }}>To Do</option>
                                            <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                            <option value="done" {{ $task->status === 'done' ? 'selected' : '' }}>Done</option>
                                        </select>
                                    </form>
                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline form-delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endif
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.form-delete').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Hapus tugas ini?',
                text: 'Data yang dihapus tidak bisa dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#C86B44',
                cancelButtonColor: '#87756A',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush