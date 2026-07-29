@props([
    'code',
    'type' => 'education',
])

<svg
    {{ $attributes->merge(['class' => 'h-14 w-14 shrink-0']) }}
    viewBox="0 0 64 64"
    role="img"
    aria-label="{{ $code }} institutional mark"
>
    @if ($type === 'membership')
        <circle cx="32" cy="32" r="29" fill="#0F2486" />
        <circle cx="32" cy="32" r="23" fill="none" stroke="#D6A23A" stroke-width="2" />
        <path d="M20 42h24M24 38h16M27 25h10l5 8H22l5-8Z" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        <text x="32" y="52" fill="#D6A23A" font-family="Inter, Arial, sans-serif" font-size="8" font-weight="700" text-anchor="middle">{{ $code }}</text>
    @else
        <path d="M32 3 57 12v18c0 15-10 25-25 31C17 55 7 45 7 30V12L32 3Z" fill="#0F2486" />
        <path d="M32 8 52 15v15c0 11-7 20-20 26-13-6-20-15-20-26V15L32 8Z" fill="none" stroke="#D6A23A" stroke-width="2" />
        <path d="m19 25 13-7 13 7-13 7-13-7Zm5 5v8m16-8v8M21 41h22" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        <text x="32" y="51" fill="#D6A23A" font-family="Inter, Arial, sans-serif" font-size="8" font-weight="700" text-anchor="middle">{{ $code }}</text>
    @endif
</svg>
