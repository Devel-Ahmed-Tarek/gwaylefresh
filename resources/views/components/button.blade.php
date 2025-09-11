@props([
    'type' => 'submit',
    'class' => 'bg-indigo-600 hover:bg-indigo-700 text-white',
])

<button type="{{ $type }}"
    {{ $attributes->merge(['class' => "px-4 py-2 rounded-lg shadow-md font-semibold transition-colors duration-200 $class"]) }}>
    {{ $slot }}
</button>
