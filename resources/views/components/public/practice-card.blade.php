@props([
    'eyebrow',
    'title',
    'description',
    'href',
    'button',
    'variant' => 'navy',
    'icon' => 'scale',
    'image' => null,
    'imageAlt' => '',
    'imageLoading' => 'lazy',
    'points' => [],
])

@php
    $isGold = $variant === 'gold';

    $accentClass = $isGold
        ? 'bg-[#B7791F]'
        : 'bg-[#0F2486]';

    $linkClass = $isGold
        ? 'text-[#B7791F]'
        : 'text-[#0F2486]';

    $buttonClass = $isGold
        ? 'bg-[#B7791F] text-white hover:bg-[#94600F] focus:ring-[#B7791F]'
        : 'bg-[#0F2486] text-white hover:bg-[#223389] focus:ring-[#0F2486]';

    $iconWrapClass = $isGold
        ? 'bg-[#B7791F]/10 text-[#B7791F]'
        : 'bg-[#0F2486]/10 text-[#0F2486]';
@endphp

<a
    href="{{ $href }}"
    {{ $attributes->class([
        'orina-card-hover group block h-full overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-[#0F2486] focus:ring-offset-4',
    ]) }}
>
    <div
        class="absolute inset-x-0 top-0 h-1.5 {{ $accentClass }}"
        aria-hidden="true"
    ></div>

    @if ($image)
        <div class="orina-image-frame aspect-[16/9] rounded-none">
            <x-public.responsive-image
                :src="$image"
                :alt="$imageAlt"
                :loading="$imageLoading"
            />
        </div>
    @endif

    <div class="p-7 sm:p-8">
        <div class="mb-5 flex items-center gap-3">
            <span class="inline-flex h-11 w-11 items-center justify-center rounded-lg {{ $iconWrapClass }}">
                <x-icons.icon :name="$icon" class="h-5 w-5" />
            </span>

            <p
                class="text-xs font-bold uppercase {{ $linkClass }}"
            >
                {{ $eyebrow }}
            </p>
        </div>

        <h2
            class="font-serif text-2xl font-bold leading-tight text-slate-950 sm:text-3xl"
        >
            {{ $title }}
        </h2>

        <p class="mt-5 max-w-xl text-base leading-8 text-slate-600">
            {{ $description }}
        </p>

        @if (count($points) > 0)
            <ul class="mt-6 grid gap-3 text-sm text-slate-600">
                @foreach ($points as $point)
                    <li class="flex gap-3">
                        <span class="mt-1 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full {{ $iconWrapClass }}">
                            <x-icons.icon name="shield" class="h-3.5 w-3.5" />
                        </span>

                        <span>{{ $point }}</span>
                    </li>
                @endforeach
            </ul>
        @endif

        <div class="mt-8">
            <span
                class="inline-flex items-center justify-center gap-2 rounded-md px-5 py-3 text-sm font-bold transition {{ $buttonClass }}"
            >
                {{ $button }}

                <span
                    aria-hidden="true"
                    class="transition-transform group-hover:translate-x-1"
                >
                    →
                </span>
            </span>
        </div>
    </div>
</a>
