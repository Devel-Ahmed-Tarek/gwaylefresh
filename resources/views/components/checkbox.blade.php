@props(['id' => null, 'name', 'label' => '', 'checked' => false])

<div class="form-check mb-3">
    <input type="checkbox" id="{{ $id }}" name="{{ $name }}" value="1"
        {{ $checked ? 'checked' : '' }} {{ $attributes->merge(['class' => 'form-check-input']) }}>

    @if ($label)
        <label class="form-check-label fw-semibold" for="{{ $id }}">
            {{ $label }}
        </label>
    @endif

    @error($name)
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>
