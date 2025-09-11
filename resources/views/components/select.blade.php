@props(['id' => $name, 'name', 'label' => '', 'options' => [], 'selected' => null, 'required' => ''])

<div class="mb-3">
    @if ($label)
        <label for="{{ $id }}" class="form-label fw-semibold">{{ $label }}</label>
    @endif

    <select id="{{ $id }}" name="{{ $name }}" {{ $required ? 'required' : '' }}
        {{ $attributes->merge(['class' => 'form-select rounded-3 shadow-sm']) }}>
        {{ $slot }}
    </select>

    @error($name)
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>
