@props([
    'src',
    'alt',
    'fallback' => config('site-images.professional_workspace'),
    'sources' => [],
    'loading' => 'lazy',
    'fetchpriority' => null,
    'fit' => 'cover',
])

@php
    $resolvedFallback = filled($fallback) ? $fallback : '/images/placeholders/legal-placeholder.webp';
    $resolvedSrc = filled($src) ? $src : $resolvedFallback;
@endphp

<picture class="block h-full w-full">
    @foreach ($sources as $source)
        <source
            srcset="{{ $source['srcset'] }}"
            @isset($source['type']) type="{{ $source['type'] }}" @endisset
            @isset($source['media']) media="{{ $source['media'] }}" @endisset
        >
    @endforeach

    <img
        src="{{ $resolvedSrc }}"
        alt="{{ $alt }}"
        loading="{{ $loading }}"
        @if ($fetchpriority) fetchpriority="{{ $fetchpriority }}" @endif
        decoding="async"
        referrerpolicy="no-referrer"
        {{ $attributes->class([
            'h-full w-full',
            'object-contain' => $fit === 'contain',
            'object-cover' => $fit !== 'contain',
        ]) }}
        onerror="this.onerror=null; this.src='{{ $resolvedFallback }}';"
    >
</picture>
