@extends('layouts.app')

@section('title', 'To-Do List - RemindDo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Daftar Tugas Saya</h4>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm">+ Tambah Tugas</a>
</div>

<form action="{{ route('tasks.index') }}" method="GET" class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3">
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
    <div class="btn-group btn-group-sm" role="group" aria-label="Filter urgensi">
        <a href="{{ request()->fullUrlWithQuery(['urgency' => null]) }}"
            class="btn {{ request('urgency') ? 'btn-outline-secondary' : 'btn-secondary' }}"
            @if (! request('urgency')) aria-current="true" @endif>Semua</a>
        @foreach (\App\Enums\UrgencyLevel::cases() as $level)
            <a href="{{ request()->fullUrlWithQuery(['urgency' => $level->value]) }}"
                class="btn {{ request('urgency') === $level->value ? 'btn-secondary' : 'btn-outline-secondary' }}"
                @if (request('urgency') === $level->value) aria-current="true" @endif>{{ $level->label() }}</a>
        @endforeach
    </div>

    <div class="btn-group btn-group-sm" role="group" aria-label="Mode tampilan">
        <a href="{{ request()->fullUrlWithQuery(['view' => null]) }}"
            class="btn {{ $view === 'list' ? 'btn-primary' : 'btn-outline-primary' }}"
            @if ($view === 'list') aria-current="true" @endif>Daftar</a>
        <a href="{{ request()->fullUrlWithQuery(['view' => 'board']) }}"
            class="btn {{ $view === 'board' ? 'btn-primary' : 'btn-outline-primary' }}"
            @if ($view === 'board') aria-current="true" @endif>Board</a>
    </div>
</div>

@if ($view === 'board')
    <x-urgency-board :tasks="$tasks" />
@else
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        @if ($tasks->isEmpty())
            <div class="p-4 text-center text-muted small">
                Belum ada tugas. Klik <strong>+ Tambah Tugas</strong> untuk mulai!
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 50px;">Done</th>
                            <th>Tugas</th>
                            <th>Urgensi</th>
                            <th>Status</th>
                            <th>Deadline</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tasks as $task)
                            @php $isDone = $task->status === 'done'; @endphp
                            <tr class="{{ $isDone ? 'table-light text-muted' : '' }}">
                                <td class="ps-3">
                                    <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="checkbox" class="form-check-input"
                                            onchange="this.form.submit()"
                                            {{ $isDone ? 'checked' : '' }}>
                                    </form>
                                </td>
                                <td>
                                    <div class="fw-semibold {{ $isDone ? 'text-decoration-line-through' : '' }}">
                                        {{ $task->title }}
                                    </div>
                                    @if ($task->description)
                                        <div class="small text-muted">{{ $task->description }}</div>
                                    @endif
                                </td>
                                <td>
                                    <x-urgency-badge :level="$task->effective_urgency" />
                                    @if ($task->effective_urgency->value !== $task->urgency_level)
                                        <div class="small text-muted">Naik otomatis (deadline &lt; 24 jam)</div>
                                    @endif
                                </td>
                                <td>
                                    @if ($task->status === 'done')
                                        <span class="badge bg-success">Done</span>
                                    @elseif ($task->status === 'in_progress')
                                        <span class="badge bg-warning text-dark">In Progress</span>
                                    @else
                                        <span class="badge bg-secondary">To Do</span>
                                    @endif
                                </td>
                                <td class="small">
                                    @if ($task->deadline)
                                        @php
                                            $isOverdue = !$isDone && $task->deadline->isPast();
                                            $isToday = !$isDone && $task->deadline->isToday();
                                        @endphp
                                        <div class="{{ $isOverdue ? 'text-danger fw-semibold' : '' }}">
                                            {{ $task->deadline->format('d M Y H:i') }}
                                        </div>
                                        @if ($isOverdue)
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Terlambat</span>
                                        @elseif ($isToday)
                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Hari Ini</span>
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <form action="{{ route('tasks.status', $task) }}" method="POST" class="d-inline-block me-1">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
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
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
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
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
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
