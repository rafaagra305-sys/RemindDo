@props([
    'name' => 'urgency_level',
    'selected' => null,
    'label' => 'Tingkat Urgensi',
])

@php
    $selectedValue = $selected instanceof \App\Enums\UrgencyLevel
        ? $selected->value
        : ($selected ?? \App\Enums\UrgencyLevel::default()->value);
    $current = old($name, $selectedValue);
    $id = $attributes->get('id', $name);
@endphp

<div>
    <label for="{{ $id }}" class="block text-sm font-medium text-gray-700">
        {{ $label }} <span class="text-red-600">*</span>
    </label>

    <select id="{{ $id }}" name="{{ $name }}" required
        {{ $attributes->except('id')->merge(['class' => 'mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500']) }}>
        @foreach (\App\Enums\UrgencyLevel::cases() as $option)
            <option value="{{ $option->value }}" @selected($current === $option->value)>{{ $option->label() }}</option>
        @endforeach
    </select>

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
