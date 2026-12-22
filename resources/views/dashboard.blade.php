@extends('layouts.app')

@section('title', 'Dashboard - RemindDo')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-1">Halo, {{ Auth::user()->name }}!</h4>
        <p class="text-muted small mb-4">{{ Auth::user()->email }}</p>

        <div class="alert alert-light border text-center text-muted small mb-3">
            Ini halaman Dashboard sementara (F4-03 berhasil). Nanti disambungkan dengan modul Dashboard milik Orang 2.
        </div>

        <a href="{{ route('tasks.index') }}" class="btn btn-primary btn-sm">Buka To-Do List</a>
    </div>
</div>
@endsection
