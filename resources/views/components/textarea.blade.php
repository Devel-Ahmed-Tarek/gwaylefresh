@props(['id' => $name, 'name', 'label' => '', 'placeholder' => '', 'value' => '', 'rows' => 5, 'required' => ''])


<div class="mb-3">
    @if ($label)
        <label for="{{ $id }}" class="form-label fw-semibold">{{ $label }}</label>
    @endif

    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }} {{ $attributes->merge(['class' => 'form-control rounded-3 shadow-sm']) }}>{{ old($name) }}</textarea>

    @error($name)
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>
