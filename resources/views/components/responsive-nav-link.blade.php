@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full border-l-4 border-[#D6A23A] bg-white/10 py-2 pe-4 ps-3 text-start text-base font-bold text-white transition focus:outline-none'
            : 'block w-full border-l-4 border-transparent py-2 pe-4 ps-3 text-start text-base font-semibold text-blue-100 transition hover:border-white/30 hover:bg-white/10 hover:text-white focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
