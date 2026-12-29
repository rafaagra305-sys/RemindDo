@extends('layouts.app')

@section('title', 'Dashboard - RemindDo')
@section('header_title', 'Dashboard')

@section('header_actions')
    <a href="{{ route('tasks.index') }}" class="rd-btn-primary">
        <i data-lucide="list-todo" style="width:16px;height:16px;"></i>
        <span>Buka To-Do List</span>
    </a>
@endsection

@section('content')
<section class="rd-hero">
    <div>
        <h1 class="rd-serif">Halo, {{ Auth::user()->name }}!</h1>
        <p>Ringkasan tugasmu hari ini.</p>
    </div>
    <span class="rd-mono" style="color:var(--rd-text-muted);">
        {{ now()->locale('id')->translatedFormat('l, d M Y') }}
    </span>
</section>

<x-dashboard-kpi :stats="$stats" class="mb-4" />

<x-dashboard-charts :stats="$stats" class="mb-4" />

<x-dashboard-urgent-list :tasks="$urgentTasks" :reminders="$nextReminders" />
@endsection