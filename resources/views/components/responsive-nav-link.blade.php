@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex w-full items-center gap-3 border-l-4 border-amber-400 bg-white/10 py-3 ps-4 pe-4 text-start text-base font-semibold text-amber-400 focus:outline-none transition duration-150'
            : 'flex w-full items-center gap-3 border-l-4 border-transparent py-3 ps-4 pe-4 text-start text-base font-medium text-navy-100 hover:border-navy-300 hover:bg-white/5 hover:text-white focus:outline-none focus:bg-white/5 transition duration-150';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
