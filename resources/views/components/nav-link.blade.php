@props(['active' => false])

@php
$classes = $active
            ? 'border-b-2 border-blue-600 text-gray-600 px-3 py-2 text-sm font-medium'
            : 'text-gray-600 hover:bg-gray-100 px-3 py-2 rounded-md text-sm font-medium';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
