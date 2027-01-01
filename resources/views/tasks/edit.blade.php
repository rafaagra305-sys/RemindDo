@extends('layouts.app')

@section('title', 'Edit Tugas - RemindDo')
@section('header_title', 'Edit Tugas')

@section('header_actions')
    <a href="{{ route('tasks.index') }}" class="rd-btn-secondary">
        <i data-lucide="arrow-left" style="width:15px;height:15px;"></i>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="rd-card">
            <div class="card-body p-4">
                <h2 class="rd-serif fw-bold mb-1" style="font-size:24px;">Edit Tugas</h2>
                <p class="small mb-4" style="color:var(--rd-text-muted);">Perbarui detail, prioritas, status, atau pengingat tugasmu.</p>

                @if ($errors->any())
                    <div class="alert alert-danger small">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('tasks.update', $task) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Judul Tugas <span class="text-danger">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $task->title) }}" class="form-control" maxlength="200" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi (Opsional)</label>
                        <textarea name="description" rows="3" class="form-control">{{ old('description', $task->description) }}</textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <x-urgency-select :selected="$task->urgency_level" />
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="todo" {{ old('status', $task->status) === 'todo' ? 'selected' : '' }}>To Do</option>
                                <option value="in_progress" {{ old('status', $task->status) === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="done" {{ old('status', $task->status) === 'done' ? 'selected' : '' }}>Done</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deadline <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="deadline"
                            value="{{ old('deadline', $task->deadline ? $task->deadline->format('Y-m-d\TH:i') : '') }}"
                            class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <x-reminder-select :reminder="$task->reminder" />
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lampiran File (Opsional)</label>

                        @if ($task->attachment_path)
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 p-2 px-3 mb-2 rounded-3"
                                style="background:var(--rd-bg-elevated);border:1px solid var(--rd-border);">
                                <span class="rd-mono text-truncate" style="max-width:260px;color:var(--rd-text-heading);">
                                    {{ $task->attachment_name }}
                                </span>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('tasks.attachment.download', $task) }}"
                                    class="rd-btn-secondary">Unduh</a>
                                    <button type="submit" form="form-delete-attachment"
                                            class="btn btn-outline-danger btn-sm">Hapus</button>
                                </div>
                            </div>
                        @endif

                        <input type="file" name="attachment" class="form-control"
                            accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <div class="rd-mono mt-1" style="color:var(--rd-text-muted);font-size:11px;">
                            Kosongkan jika tidak ingin mengganti file. Maksimal 5 MB.
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update Tugas</button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@if ($task->attachment_path)
    <form id="form-delete-attachment"
          action="{{ route('tasks.attachment.destroy', $task) }}"
          method="POST" class="d-none">
        @csrf
        @method('DELETE')
    </form>
@endif