@extends('layouts.app')

@section('title', 'Tambah Tugas - RemindDo')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-3">Tambah Tugas Baru</h4>

                @if ($errors->any())
                    <div class="alert alert-danger small">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('tasks.store') }}" method="POST">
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
                        <label class="form-label">Tingkat Urgensi <span class="text-danger">*</span></label>
                        <select name="urgency_level" class="form-select" required>
                            <option value="low" {{ old('urgency_level') === 'low' ? 'selected' : '' }}>Low (Rendah)</option>
                            <option value="medium" {{ old('urgency_level', 'medium') === 'medium' ? 'selected' : '' }}>Medium (Sedang)</option>
                            <option value="high" {{ old('urgency_level') === 'high' ? 'selected' : '' }}>High (Tinggi)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Deadline <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="deadline" value="{{ old('deadline') }}" class="form-control" required>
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
