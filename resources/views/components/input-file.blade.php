@props(['id' => null, 'name', 'label' => '', 'accept' => 'image/*', 'required' => ''])

<div class="mb-3">
    @if ($label)
        <label for="{{ $id }}" class="form-label fw-semibold">{{ $label }}</label>
    @endif

    <input type="file" id="{{ $id }}" name="{{ $name }}" accept="{{ $accept }}"
        {{ $required ? 'required' : '' }} {{ $attributes->merge(['class' => 'form-control rounded-3 shadow-sm']) }}>

    @error($name)
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>
