@extends('layouts.app')

@section('title', 'Pengaturan Notifikasi - RemindDo')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-1">Pengaturan Notifikasi Email</h4>
                <p class="text-muted small mb-4">Atur apakah kamu ingin menerima email pengingat otomatis beserta jadwal bawaannya.</p>

                @if ($errors->any())
                    <div class="alert alert-danger small">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('settings.notifications.update') }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <input type="hidden" name="email_notifications_enabled" value="0">
                        <div class="form-check form-switch">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                role="switch"
                                id="email_notifications_enabled"
                                name="email_notifications_enabled"
                                value="1"
                                {{ old('email_notifications_enabled', $user->email_notifications_enabled) ? 'checked' : '' }}
                            >
                            <label class="form-check-label fw-semibold" for="email_notifications_enabled">
                                Aktifkan Pengingat Email
                            </label>
                        </div>
                        <div class="form-text">Jika dimatikan, sistem tidak akan mengirim email pengingat tugas ke <strong>{{ $user->email }}</strong>.</div>
                    </div>

                    <div class="mb-4">
                        <label for="default_reminder_type" class="form-label">Pengingat Default Saat Tambah Tugas</label>
                        @php
                            $defaultType = old('default_reminder_type', $user->default_reminder_type ?? '');
                        @endphp
                        <select name="default_reminder_type" id="default_reminder_type" class="form-select">
                            <option value="" {{ $defaultType === '' ? 'selected' : '' }}>Tanpa Pengingat</option>
                            <option value="1_hour_before" {{ $defaultType === '1_hour_before' ? 'selected' : '' }}>1 Jam Sebelum Deadline</option>
                            <option value="3_hours_before" {{ $defaultType === '3_hours_before' ? 'selected' : '' }}>3 Jam Sebelum Deadline</option>
                            <option value="1_day_before" {{ $defaultType === '1_day_before' ? 'selected' : '' }}>1 Hari Sebelum Deadline</option>
                        </select>
                        <div class="form-text">Otomatis terpilih setiap kali kamu membuat tugas baru.</div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
