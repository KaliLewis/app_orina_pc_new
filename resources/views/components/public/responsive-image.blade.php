@props([
    'src',
    'alt',
    'fallback' => asset('images/placeholders/legal-placeholder.webp'),
    'sources' => [],
    'loading' => 'lazy',
])

<picture>
    @foreach ($sources as $source)
        <source
            srcset="{{ $source['srcset'] }}"
            @isset($source['type']) type="{{ $source['type'] }}" @endisset
            @isset($source['media']) media="{{ $source['media'] }}" @endisset
        >
    @endforeach

    <img
        src="{{ $src }}"
        alt="{{ $alt }}"
        loading="{{ $loading }}"
        decoding="async"
        {{ $attributes->class('h-full w-full object-cover') }}
        onerror="this.onerror=null; this.src='{{ $fallback }}';"
    >
</picture>
