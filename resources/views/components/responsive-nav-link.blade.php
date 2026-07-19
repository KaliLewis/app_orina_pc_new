@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full border-l-4 border-[#B7791F] bg-[#F9FFFF] py-2 pe-4 ps-3 text-start text-base font-bold text-[#0F2486] transition focus:outline-none focus:border-[#0F2486] focus:bg-blue-50'
            : 'block w-full border-l-4 border-transparent py-2 pe-4 ps-3 text-start text-base font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50 hover:text-[#0F2486] focus:outline-none focus:border-slate-300 focus:bg-slate-50 focus:text-[#0F2486]';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
