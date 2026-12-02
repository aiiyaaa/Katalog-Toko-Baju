@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-3 border-l-4 border-denim text-start text-base font-medium text-denim-dark bg-sand focus:outline-none focus:text-denim-dark focus:bg-sand-dark focus:border-denim-dark transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-3 border-l-4 border-transparent text-start text-base font-medium text-ink-soft hover:text-ink hover:bg-paper hover:border-sand-dark focus:outline-none focus:text-ink focus:bg-paper focus:border-sand-dark transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
