@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-accent-400 text-start text-base font-medium text-accent-300 bg-accent-500/10 focus:outline-none focus:text-accent-200 focus:bg-accent-500/20 focus:border-accent-300 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-400 hover:text-gray-200 hover:bg-white/5 hover:border-gray-600 focus:outline-none focus:text-gray-200 focus:bg-white/5 focus:border-gray-600 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
