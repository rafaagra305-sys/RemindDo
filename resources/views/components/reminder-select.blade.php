@props(['reminder' => null])

@php
    $defaultType = request()->routeIs('tasks.create')
        ? (auth()->user()?->default_reminder_type ?? '')
        : '';
    $selectedType = old('reminder_type', $reminder?->reminder_type ?? $defaultType);
    $customTime = old('remind_at', $reminder?->remind_at?->format('Y-m-d\TH:i') ?? '');
@endphp

<div class="mb-3">
    <label for="reminder_type" class="form-label">Pengingat Email (Opsional)</label>
    <select name="reminder_type" id="reminder_type" class="form-select">
        <option value="" {{ $selectedType === '' ? 'selected' : '' }}>Tanpa Pengingat</option>
        <option value="1_hour_before" {{ $selectedType === '1_hour_before' ? 'selected' : '' }}>1 Jam Sebelum Deadline</option>
        <option value="3_hours_before" {{ $selectedType === '3_hours_before' ? 'selected' : '' }}>3 Jam Sebelum Deadline</option>
        <option value="1_day_before" {{ $selectedType === '1_day_before' ? 'selected' : '' }}>1 Hari Sebelum Deadline</option>
        <option value="custom" {{ $selectedType === 'custom' ? 'selected' : '' }}>Pilih Waktu Custom</option>
    </select>
</div>

<div id="custom-reminder-wrapper" class="mb-3 {{ $selectedType === 'custom' ? '' : 'd-none' }}">
    <label for="remind_at" class="form-label">Waktu Pengingat Custom <span class="text-danger">*</span></label>
    <input
        type="datetime-local"
        name="remind_at"
        id="remind_at"
        value="{{ $customTime }}"
        class="form-control"
        {{ $selectedType === 'custom' ? 'required' : '' }}
    >
    <div class="form-text">Email pengingat akan dikirim otomatis pada tanggal & jam ini (WIB).</div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const typeSelect = document.getElementById('reminder_type');
        const customWrapper = document.getElementById('custom-reminder-wrapper');
        const customInput = document.getElementById('remind_at');

        function toggleCustomReminder() {
            const isCustom = typeSelect.value === 'custom';
            customWrapper.classList.toggle('d-none', !isCustom);
            customInput.required = isCustom;
            if (!isCustom) {
                customInput.value = '';
            }
        }

        typeSelect.addEventListener('change', toggleCustomReminder);
    });
</script>
