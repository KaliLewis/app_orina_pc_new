@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'alignment' => 'center',
])

@php
    $alignmentClasses = $alignment === 'left'
        ? 'text-left items-start'
        : 'text-center items-center';
@endphp

<div class="orina-section-heading flex flex-col {{ $alignmentClasses }}">
    @if ($eyebrow)
        <p class="orina-eyebrow text-xs font-bold uppercase tracking-[0.2em] text-[#B7791F]">
            {{ $eyebrow }}
        </p>
    @endif

    <h2
        class="mt-3 max-w-3xl font-serif text-3xl font-bold leading-tight text-slate-950 sm:text-4xl"
    >
        {{ $title }}
    </h2>

    @if ($description)
        <p class="mt-5 max-w-2xl text-base leading-8 text-slate-600">
            {{ $description }}
        </p>
    @endif
</div>
