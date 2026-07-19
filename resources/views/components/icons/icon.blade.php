@props([
    'name',
])

@php
    $base = $attributes->has('class') ? '' : 'h-5 w-5';
@endphp

@switch($name)
    @case('briefcase')
        <svg {{ $attributes->class($base) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M10 6V5a2 2 0 0 1 2-2h0a2 2 0 0 1 2 2v1" />
            <path d="M3 8a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v9a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V8Z" />
            <path d="M3 12h18" />
            <path d="M10 12v2h4v-2" />
        </svg>
        @break

    @case('family')
        <svg {{ $attributes->class($base) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="9" cy="7" r="3" />
            <circle cx="17" cy="8" r="2.5" />
            <path d="M3.5 20a5.5 5.5 0 0 1 11 0" />
            <path d="M14.5 18.5a4.4 4.4 0 0 1 6 1.5" />
        </svg>
        @break

    @case('globe')
        <svg {{ $attributes->class($base) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <path d="M3 12h18" />
            <path d="M12 3a13.5 13.5 0 0 1 0 18" />
            <path d="M12 3a13.5 13.5 0 0 0 0 18" />
        </svg>
        @break

    @case('lock')
        <svg {{ $attributes->class($base) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="5" y="10" width="14" height="10" rx="2" />
            <path d="M8 10V7a4 4 0 0 1 8 0v3" />
            <path d="M12 14v2" />
        </svg>
        @break

    @case('scale')
        <svg {{ $attributes->class($base) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 3v18" />
            <path d="M5 6h14" />
            <path d="m6 6-3 7h6L6 6Z" />
            <path d="m18 6-3 7h6l-3-7Z" />
            <path d="M8 21h8" />
        </svg>
        @break

    @case('shield')
        <svg {{ $attributes->class($base) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 3 5 6v5c0 4.8 2.8 8.4 7 10 4.2-1.6 7-5.2 7-10V6l-7-3Z" />
            <path d="m9 12 2 2 4-4" />
        </svg>
        @break

    @case('spark')
        <svg {{ $attributes->class($base) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3Z" />
            <path d="m18 16 .8 2.2L21 19l-2.2.8L18 22l-.8-2.2L15 19l2.2-.8.8-2.2Z" />
        </svg>
        @break

    @default
        <svg {{ $attributes->class($base) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <path d="m9 12 2 2 4-4" />
        </svg>
@endswitch
