@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-2.5 pt-1 border-b-2 border-primary-600 text-sm font-semibold leading-5 text-primary-700 focus:outline-none transition duration-150 ease-in-out'
            : 'inline-flex items-center px-2.5 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-ink-600 hover:text-ink-900 hover:border-ink-300 focus:outline-none focus:text-ink-900 focus:border-ink-300 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
