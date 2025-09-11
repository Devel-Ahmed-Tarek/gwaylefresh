@props([
    'id' => null,
    'name',
    'type' => 'text',
    'label' => '',
    'value' => '',
    'placeholder' => '',
    'required' => '',
])

<div class="mb-3">
    @if ($label)
        <label for="{{ $id }}" class="form-label fw-semibold">{{ $label }}</label>
    @endif

    <input type="{{ $type }}" id="{{ $id }}" name="{{ $name }}" value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}" {{ $required ? 'required' : '' }}
        {{ $attributes->merge(['class' => 'form-control rounded-3 shadow-sm']) }}>

    @error($name)
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>
