@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center px-4 py-3 mb-2 rounded-lg bg-sun-50 text-sun-600 font-medium transition-colors group'
            : 'flex items-center px-4 py-3 mb-2 rounded-lg text-neutral-500 hover:bg-sun-50 hover:text-sun-600 font-medium transition-colors group';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
