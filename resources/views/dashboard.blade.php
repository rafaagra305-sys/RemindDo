@extends('layouts.app')

@section('title', 'Dashboard - RemindDo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Halo, {{ Auth::user()->name }}!</h4>
        <p class="text-muted small mb-0">Ringkasan tugasmu hari ini.</p>
    </div>
    <a href="{{ route('tasks.index') }}" class="btn btn-primary btn-sm">Buka To-Do List</a>
</div>

<x-dashboard-kpi :stats="$stats" class="mb-4" />

<x-dashboard-charts :stats="$stats" class="mb-4" />

<x-dashboard-urgent-list :tasks="$urgentTasks" :reminders="$nextReminders" />
@endsection
