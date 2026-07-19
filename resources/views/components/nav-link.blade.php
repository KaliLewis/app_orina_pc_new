@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center border-b-2 border-[#B7791F] px-1 pt-1 text-sm font-bold leading-5 text-[#0F2486] transition focus:outline-none focus:border-[#0F2486]'
            : 'inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-semibold leading-5 text-slate-600 transition hover:border-slate-300 hover:text-[#0F2486] focus:outline-none focus:border-slate-300 focus:text-[#0F2486]';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
