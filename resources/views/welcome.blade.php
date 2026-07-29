@extends('layouts.public')

@section(
    'title',
    'Orina Law P.C. | Immigration, Privacy & Compliance Attorneys'
)

@section(
    'meta_description',
    'Orina Law P.C. provides immigration representation to individuals and families and attorney-led privacy and compliance counsel to businesses.'
)

@section('content')
    @php
        $fallbackImage = config('site-images.professional_workspace');
        $heroSlides = [
            [
                'eyebrow' => 'Immigration',
                'title' => 'A clear path through important immigration decisions',
                'description' => 'Representation for families, professionals, status matters, citizenship, and humanitarian needs.',
                'image' => config('site-images.immigration'),
                'alt' => 'Air travel representing immigration opportunities and family reunification',
                'href' => route('immigration.index'),
                'link' => 'Explore Immigration',
                'icon' => 'family',
            ],
            [
                'eyebrow' => 'Privacy & Compliance',
                'title' => 'Legal leadership for modern compliance obligations',
                'description' => 'Practical counsel for privacy programs, contracts, healthcare, AI governance, and regulatory risk.',
                'image' => config('site-images.privacy_compliance'),
                'alt' => 'Professional working securely with privacy and compliance information',
                'href' => route('privacy-compliance.index'),
                'link' => 'Explore Compliance',
                'icon' => 'shield',
            ],
            [
                'eyebrow' => 'Legal Resources',
                'title' => 'Useful guidance before your next legal decision',
                'description' => 'Explore practical information organized around immigration, privacy, healthcare, and AI governance.',
                'image' => config('site-images.legal_documents'),
                'alt' => 'Legal documents and notes prepared for informed decision making',
                'href' => route('resources'),
                'link' => 'Browse Resources',
                'icon' => 'scale',
            ],
        ];
    @endphp

    @push('head')
        <link rel="preload" as="image" href="{{ $heroSlides[0]['image'] }}" fetchpriority="high">
    @endpush

    <div class="orina-home">
    {{-- Hero --}}
    <section class="orina-hero-shell relative overflow-hidden bg-[#F9FFFF]">
        <div class="orina-hero-photo" style="background-image: url('{{ config('site-images.immigration') }}')" aria-hidden="true"></div>
        <div
            class="relative z-10 mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 sm:py-20 lg:grid-cols-[1.05fr_0.95fr] lg:px-8 lg:py-24"
        >
            <div>
                <p
                    class="text-xs font-bold uppercase text-[#B7791F]"
                >
                    Immigration | Privacy & Compliance
                </p>

                <h1
                    class="mt-6 max-w-4xl font-serif text-4xl font-bold leading-[1.12] text-slate-950 sm:text-5xl lg:text-6xl"
                >
                    Legal counsel for individuals, families, and businesses
                </h1>

                <p
                    class="mt-7 max-w-2xl text-lg leading-8 text-slate-600"
                >
                    Orina Law P.C. is an immigration, privacy, and compliance
                    law firm serving individuals, families, professionals, and
                    businesses.
                </p>

                <div class="mt-10 flex flex-col gap-4 sm:flex-row">
                    <button
                        type="button"
                        data-consultation-trigger
                        data-practice="immigration"
                        class="inline-flex items-center justify-center gap-2 rounded-md bg-[#0F2486] px-6 py-4 text-sm font-bold text-white transition hover:bg-[#223389] focus:outline-none focus:ring-2 focus:ring-[#0F2486] focus:ring-offset-2"
                    >
                        <x-icons.icon name="family" class="h-5 w-5" />
                        Immigration Consultation
                    </button>

                    <button
                        type="button"
                        data-consultation-trigger
                        data-practice="privacy"
                        class="inline-flex items-center justify-center gap-2 rounded-md bg-[#B7791F] px-6 py-4 text-sm font-bold text-white transition hover:bg-[#94600F] focus:outline-none focus:ring-2 focus:ring-[#B7791F] focus:ring-offset-2"
                    >
                        <x-icons.icon name="briefcase" class="h-5 w-5" />
                        Privacy & Compliance Consultation
                    </button>
                </div>

                <p class="mt-7 max-w-2xl text-xs leading-6 text-slate-500">
                    Do not submit confidential, privileged, sensitive, or
                    time-critical information through website forms.
                    Submission does not create an attorney-client
                    relationship.
                </p>
            </div>

            <div
                class="relative"
                x-data="{ activeSlide: 0, timer: null }"
                x-init="if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(() => activeSlide = (activeSlide + 1) % 3, 6500)"
                @mouseenter="if (timer) { clearInterval(timer); timer = null }"
                @mouseleave="if (!timer && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(() => activeSlide = (activeSlide + 1) % 3, 6500)"
                @keydown.right.prevent="activeSlide = (activeSlide + 1) % 3"
                @keydown.left.prevent="activeSlide = (activeSlide + 2) % 3"
                aria-roledescription="carousel"
                aria-label="Featured legal services"
            >
                <div
                    class="relative overflow-hidden rounded-lg bg-[#0F2486] p-3 shadow-2xl"
                >
                    <div class="orina-image-frame aspect-[4/3]">
                        @foreach ($heroSlides as $index => $slide)
                            <div
                                x-cloak
                                x-show="activeSlide === {{ $index }}"
                                x-transition:enter="transition ease-out duration-500"
                                x-transition:enter-start="opacity-0 scale-[1.02]"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-300"
                                x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0"
                                class="absolute inset-0"
                            >
                                <x-public.responsive-image
                                    :src="$slide['image']"
                                    :alt="$slide['alt']"
                                    :fallback="$fallbackImage"
                                    :loading="$index === 0 ? 'eager' : 'lazy'"
                                    :fetchpriority="$index === 0 ? 'high' : 'low'"
                                />
                            </div>
                        @endforeach
                    </div>

                    @foreach ($heroSlides as $index => $slide)
                        <div x-cloak x-show="activeSlide === {{ $index }}" class="min-h-[12rem] border-t border-white/20 px-4 py-5 text-white sm:px-6">
                            <div class="flex items-start gap-4">
                                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-white/10 text-[#D6A23A]">
                                    <x-icons.icon :name="$slide['icon']" />
                                </span>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wide text-[#D6A23A]">{{ $slide['eyebrow'] }}</p>
                                    <p class="mt-1 font-serif text-lg font-bold">{{ $slide['title'] }}</p>
                                    <p class="mt-2 max-w-md text-sm leading-6 text-blue-100">{{ $slide['description'] }}</p>
                                    <a href="{{ $slide['href'] }}" class="mt-3 inline-flex items-center gap-2 text-sm font-bold text-white hover:text-[#D6A23A]">
                                        {{ $slide['link'] }} <span aria-hidden="true">→</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 flex items-center justify-center gap-2" role="tablist" aria-label="Choose featured service">
                    @foreach ($heroSlides as $index => $slide)
                        <button type="button" @click="activeSlide = {{ $index }}" class="h-2.5 rounded-full transition-all" :class="activeSlide === {{ $index }} ? 'w-8 bg-[#0F2486]' : 'w-2.5 bg-slate-300 hover:bg-slate-400'" aria-label="Show {{ $slide['eyebrow'] }} slide" :aria-selected="activeSlide === {{ $index }}"></button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Practice paths --}}
    <section class="bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-public.section-heading
                eyebrow="How we serve"
                title="Choose the legal path that fits your needs"
                description="Each practice has its own services, consultation process, resources, and legal guidance."
            />

            <div class="mt-12 grid gap-7 lg:grid-cols-2">
                <x-public.practice-card
                    eyebrow="Individuals and families"
                    title="Immigration Law"
                    description="Strategic immigration representation for individuals, families, professionals, and businesses navigating the United States immigration system."
                    :href="route('immigration.index')"
                    button="Explore Immigration Services"
                    variant="navy"
                    icon="family"
                    :image="config('site-images.immigration')"
                    image-alt="Immigration counsel for family, status, and citizenship matters"
                    image-loading="eager"
                    :points="['Family petitions and reunification', 'Status, residence, and citizenship matters', 'Humanitarian and protection-based processes']"
                />

                <x-public.practice-card
                    eyebrow="Businesses and organizations"
                    title="Privacy & Compliance Law"
                    description="Attorney-led privacy and compliance counsel for businesses that need experienced legal and compliance support without building an internal department."
                    :href="route('privacy-compliance.index')"
                    button="Explore Privacy & Compliance Services"
                    variant="gold"
                    icon="briefcase"
                    :image="config('site-images.privacy_compliance')"
                    image-alt="Privacy and compliance counsel for policy, contracts, and governance"
                    image-loading="eager"
                    :points="['Predictable subscription-based counsel', 'Policies, contracts, training, and reporting', 'AI governance, vendor risk, and incident preparedness']"
                />
            </div>
        </div>
    </section>

    {{-- Why Orina --}}
    <section class="bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-public.section-heading
                eyebrow="Why Orina Law P.C."
                title="Focused legal support built around the client"
                description="The website and service model should make it easy for every visitor to understand where they belong, what support is available, and what happens next."
            />

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach ([
                        [
                            'number' => '01',
                            'title' => 'Clear practice separation',
                            'description' => 'Immigration and business clients receive distinct content, consultation paths, and service explanations.',
                            'icon' => 'globe',
                        ],
                        [
                            'number' => '02',
                            'title' => 'Attorney-led guidance',
                            'description' => 'Legal services remain at the center of every practice, engagement, and client relationship.',
                            'icon' => 'scale',
                        ],
                        [
                            'number' => '03',
                            'title' => 'Secure virtual service',
                            'description' => 'Businesses can receive privacy and compliance counsel through secure virtual services across the United States.',
                            'icon' => 'shield',
                        ],
                    ] as $item)
                        <article
                            class="orina-card-hover rounded-lg border border-slate-200 p-7"
                        >
                            <div class="flex items-center justify-between gap-4">
                                <span class="inline-flex h-11 w-11 items-center justify-center rounded-lg bg-[#B7791F]/10 text-[#B7791F]">
                                    <x-icons.icon :name="$item['icon']" />
                                </span>

                                <p class="text-sm font-bold text-[#B7791F]">
                                    {{ $item['number'] }}
                                </p>
                            </div>

                            <h3
                                class="mt-5 font-serif text-xl font-bold text-slate-950"
                            >
                                {{ $item['title'] }}
                            </h3>

                            <p class="mt-4 text-sm leading-7 text-slate-600">
                                {{ $item['description'] }}
                            </p>
                        </article>
                @endforeach
            </div>

            <div class="mt-12 flex justify-center">
                <a
                    href="{{ route('about') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-md bg-[#0F2486] px-6 py-4 text-sm font-bold text-white transition hover:bg-[#223389]"
                >
                    Learn About Orina Law P.C.
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Resources --}}
    <section class="relative overflow-hidden bg-[#F5F7FB] py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div
                class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between"
            >
                <x-public.section-heading
                    alignment="left"
                    eyebrow="Legal resources"
                    title="Practical guidance for informed decisions"
                    description="Resources will be organized by practice and subject so visitors can find relevant legal information quickly."
                />
            </div>

            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                        [
                            'title' => 'Immigration',
                            'image' => config('site-images.immigration'),
                            'alt' => 'Immigration legal documents and case notes',
                            'icon' => 'globe',
                        ],
                        [
                            'title' => 'Data Privacy',
                            'image' => config('site-images.privacy_compliance'),
                            'alt' => 'Data privacy review on a laptop',
                            'icon' => 'lock',
                        ],
                        [
                            'title' => 'AI Governance',
                            'image' => config('site-images.ai_governance'),
                            'alt' => 'Artificial intelligence governance technology interface',
                            'icon' => 'spark',
                        ],
                    ] as $category)
                        <article
                            class="orina-card-hover overflow-hidden rounded-lg bg-white shadow-sm"
                        >
                            <div class="orina-image-frame aspect-[5/3] rounded-none">
                                <x-public.responsive-image
                                    :src="$category['image']"
                                    :alt="$category['alt']"
                                    :fallback="$fallbackImage"
                                    loading="lazy"
                                />
                            </div>

                            <div class="p-6">
                                <span class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-lg bg-[#0F2486]/10 text-[#0F2486]">
                                    <x-icons.icon :name="$category['icon']" />
                                </span>

                                <p
                                    class="font-serif text-lg font-bold text-slate-950"
                                >
                                    {{ $category['title'] }}
                                </p>
                            </div>
                        </article>
                @endforeach
            </div>

            <div class="mt-12 flex justify-center">
                <a
                    href="{{ route('resources') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-md bg-[#0F2486] px-6 py-4 text-sm font-bold text-white transition hover:bg-[#223389]"
                >
                    Browse all resources
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="bg-white py-20">
        <div
            class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"
        >
            <div
                class="orina-cta-shadow relative overflow-hidden rounded-lg bg-[#223389] px-6 py-12 text-center text-white sm:px-10 lg:px-14"
            >
                <div>
                    <p
                        class="relative text-xs font-bold uppercase text-[#D6A23A]"
                    >
                        Start with the right consultation
                    </p>

                    <h2
                        class="relative mx-auto mt-4 max-w-2xl font-serif text-3xl font-bold"
                    >
                        Choose the practice that best matches your legal needs
                    </h2>

                    <p class="relative mx-auto mt-4 max-w-2xl text-sm leading-7 text-blue-100">
                        Open the consultation drawer for the practice that fits the matter so the intake questions and next-step review match the legal path.
                    </p>
                </div>

                <div
                    class="relative mx-auto mt-8 flex max-w-2xl flex-col justify-center gap-3 sm:flex-row"
                >
                    <button
                        type="button"
                        data-consultation-trigger
                        data-practice="immigration"
                        class="inline-flex items-center justify-center gap-2 rounded-md bg-white px-6 py-4 text-sm font-bold text-[#0F2486] transition hover:bg-blue-50"
                    >
                        <x-icons.icon name="family" class="h-5 w-5" />
                        Immigration Consultation
                    </button>

                    <button
                        type="button"
                        data-consultation-trigger
                        data-practice="privacy"
                        class="inline-flex items-center justify-center gap-2 rounded-md bg-[#B7791F] px-6 py-4 text-sm font-bold text-white transition hover:bg-[#94600F]"
                    >
                        <x-icons.icon name="briefcase" class="h-5 w-5" />
                        Privacy & Compliance Consultation
                    </button>
                </div>
            </div>
        </div>
    </section>
    </div>
@endsection
