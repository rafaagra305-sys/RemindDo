@extends('layouts.app')

@section('title', 'Tambah Tugas - RemindDo')
@section('header_title', 'Tambah Tugas')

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
                <h2 class="rd-serif fw-bold mb-1" style="font-size:24px;">Tambah Tugas Baru</h2>
                <p class="small mb-4" style="color:var(--rd-text-muted);">Isi detail tugas dan deadline untuk pengingat otomatis.</p>

                @if ($errors->any())
                    <div class="alert alert-danger small">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('tasks.store') }}" method="POST" enctype="multipart/form-data" onsubmit="this.querySelector('button[type=submit]').disabled = true;">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Judul Tugas <span class="text-danger">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" class="form-control" maxlength="200" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi (Opsional)</label>
                        <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <x-urgency-select />
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deadline <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="deadline" value="{{ old('deadline') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lampiran File (Opsional)</label>
                        <input type="file" name="attachment" class="form-control"
                            accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <div class="rd-mono mt-1" style="color:var(--rd-text-muted);font-size:11px;">
                            Format: PDF, DOC, DOCX, JPG, PNG · Maksimal 5 MB
                        </div>
                        </div>

                    <div class="mb-4">
                        <x-reminder-select />
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Tugas</button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection