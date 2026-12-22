@extends('layouts.app')

@section('title', 'Daftar - RemindDo')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-1">Buat Akun RemindDo</h4>
                <p class="text-muted small mb-4">Mulai atur tugas dan pengingat emailmu.</p>

                @if ($errors->any())
                    <div class="alert alert-danger small">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Contoh: Rafa Agra" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" placeholder="Min. 8 karakter" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Ulangi Password <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                        </div>
                    </div>

                    <hr class="my-3">
                    <p class="text-muted small mb-2">Informasi Tambahan (Opsional)</p>

                    <div class="row g-2 mb-4">
                        <div class="col-sm-6">
                            <label class="form-label">No. HP</label>
                            <input type="text" name="phone_number" value="{{ old('phone_number') }}" class="form-control" placeholder="0812...">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="birth_date" value="{{ old('birth_date') }}" class="form-control">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Daftar Sekarang</button>
                </form>

                <p class="text-center text-muted small mt-3 mb-0">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-decoration-none">Login di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
