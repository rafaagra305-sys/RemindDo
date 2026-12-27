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
    $invalid = isset($errors) && $errors->has($name) ? ' is-invalid' : '';
@endphp

<label for="{{ $id }}" class="form-label">{{ $label }} <span class="text-danger">*</span></label>
<select id="{{ $id }}" name="{{ $name }}" required {{ $attributes->except('id')->merge(['class' => 'form-select' . $invalid]) }}>
    @foreach (\App\Enums\UrgencyLevel::cases() as $option)
        <option value="{{ $option->value }}" @selected($current === $option->value)>{{ $option->label() }}</option>
    @endforeach
</select>
@error($name)
    <div class="invalid-feedback">{{ $message }}</div>
@enderror
