@php
    $homeActive = request()->routeIs('home');
    $practiceActive = $businessExperience
        ? request()->routeIs('privacy-compliance.*') && ! request()->routeIs('privacy-compliance.index')
        : request()->routeIs('immigration.*') && ! request()->routeIs('immigration.index');
    $resourcesActive = request()->routeIs('resources', 'resources.show');
    $resourceCategories = collect(config('legal-resources.categories', []))
        ->filter(fn ($category) => $category['navigation'] ?? false);
    $selectedResourceCategory = request()->routeIs('resources') ? request('category') : null;
    $primaryActiveClasses = 'bg-[#0F2486]/10 text-[#0F2486] ring-1 ring-inset ring-[#0F2486]/15';
    $dropdownActiveClasses = 'bg-[#0F2486] font-semibold text-white';
@endphp

<header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur">
    <div class="bg-[#0F2486] text-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-2 text-xs sm:px-6 lg:px-8">
            <p class="hidden sm:block">{{ $businessExperience ? 'Privacy, Compliance & Audit Counsel for Businesses' : 'Immigration Counsel for Individuals & Families' }}</p>
            <div class="ml-auto flex items-center gap-4">
                <a href="tel:+16177819054" class="transition hover:text-[#D6A23A]"><i class="fa-solid fa-phone mr-1.5" aria-hidden="true"></i>+1 (617) 781-9054</a>
                <a href="mailto:info@orinalaw.com" class="hidden transition hover:text-[#D6A23A] md:inline"><i class="fa-solid fa-envelope mr-1.5" aria-hidden="true"></i>info@orinalaw.com</a>
            </div>
        </div>
    </div>

    <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8" aria-label="Primary navigation">
        <a href="{{ route('home') }}" class="shrink-0" aria-label="Orina Law P.C. home"><img src="{{ asset('images/brand/orina-law-logo.min.png') }}" alt="Orina Law P.C." width="640" height="640" class="h-12 w-auto object-contain sm:h-14" fetchpriority="high"></a>

        <div class="hidden items-center gap-1 lg:flex">
            <a href="{{ route('home') }}" @if ($homeActive) aria-current="page" @endif class="rounded-md px-3 py-2 text-sm font-semibold transition hover:bg-slate-100 hover:text-[#0F2486] {{ $homeActive ? $primaryActiveClasses : '' }}">Home</a>

            <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                <button type="button" class="flex items-center gap-1 rounded-md px-3 py-2 text-sm font-semibold transition hover:bg-slate-100 hover:text-[#0F2486] {{ $practiceActive ? $primaryActiveClasses : '' }}" @click="open = !open" :aria-expanded="open" @if ($practiceActive) aria-current="page" @endif>
                    {{ $businessExperience ? 'Privacy, Compliance & Audit' : 'Immigration' }}
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" /></svg>
                </button>
                <div x-cloak x-show="open" x-transition class="absolute left-0 top-full w-80 pt-3">
                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white p-2 shadow-xl">
                        @if ($businessExperience)
                            @foreach ([
                                ['privacy-compliance.data-privacy', 'Data Privacy'],
                                ['privacy-compliance.regulatory', 'Regulatory Compliance'],
                                ['privacy-compliance.healthcare', 'Healthcare Compliance'],
                                ['privacy-compliance.ai-governance', 'AI Governance'],
                                ['privacy-compliance.cybersecurity', 'Cybersecurity Legal Preparedness'],
                                ['privacy-compliance.contracts', 'Technology & Data Contracts'],
                            ] as [$routeName, $label])
                                <a href="{{ route($routeName) }}" @if (request()->routeIs($routeName)) aria-current="page" @endif class="block rounded-lg px-4 py-2.5 text-sm transition {{ request()->routeIs($routeName) ? $dropdownActiveClasses : 'hover:bg-slate-50' }}">{{ $label }}</a>
                            @endforeach
                        @else
                            @foreach ([
                                ['immigration.index', 'Immigration Overview'],
                                ['immigration.family', 'Family Immigration'],
                                ['immigration.adjustment', 'Adjustment of Status'],
                                ['immigration.naturalization', 'Naturalization'],
                                ['immigration.humanitarian', 'Humanitarian Immigration'],
                            ] as [$routeName, $label])
                                <a href="{{ route($routeName) }}" @if (request()->routeIs($routeName)) aria-current="page" @endif class="block rounded-lg px-4 py-2.5 text-sm transition {{ request()->routeIs($routeName) ? $dropdownActiveClasses : 'hover:bg-slate-50' }}">{{ $label }}</a>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

            @if ($businessExperience)
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button type="button" class="flex items-center gap-1 rounded-md px-3 py-2 text-sm font-semibold transition hover:bg-slate-100 hover:text-[#0F2486]" @click="open = !open" :aria-expanded="open">
                        Immigration
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" /></svg>
                    </button>
                    <div x-cloak x-show="open" x-transition class="absolute left-0 top-full w-72 pt-3">
                        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white p-2 shadow-xl">
                            @foreach ([
                                ['immigration.index', 'Immigration Overview'],
                                ['immigration.family', 'Family Immigration'],
                                ['immigration.adjustment', 'Adjustment of Status'],
                                ['immigration.naturalization', 'Naturalization'],
                                ['immigration.humanitarian', 'Humanitarian Immigration'],
                            ] as [$routeName, $label])
                                <a href="{{ route($routeName, ['experience' => 'individual']) }}" class="block rounded-lg px-4 py-2.5 text-sm transition hover:bg-slate-50">{{ $label }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            @unless ($businessExperience)
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button type="button" class="flex items-center gap-1 rounded-md px-3 py-2 text-sm font-semibold transition hover:bg-slate-100 hover:text-[#0F2486]" @click="open = !open" :aria-expanded="open">
                        Privacy, Compliance & Audit
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" /></svg>
                    </button>
                    <div x-cloak x-show="open" x-transition class="absolute left-0 top-full w-80 pt-3">
                        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white p-2 shadow-xl">
                            @foreach ([
                                ['privacy-compliance.data-privacy', 'Data Privacy'],
                                ['privacy-compliance.regulatory', 'Regulatory Compliance'],
                                ['privacy-compliance.healthcare', 'Healthcare Compliance'],
                                ['privacy-compliance.ai-governance', 'AI Governance'],
                                ['privacy-compliance.cybersecurity', 'Cybersecurity Legal Preparedness'],
                                ['privacy-compliance.contracts', 'Technology & Data Contracts'],
                            ] as [$routeName, $label])
                                <a href="{{ route($routeName, ['experience' => 'business']) }}" class="block rounded-lg px-4 py-2.5 text-sm transition hover:bg-slate-50">{{ $label }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endunless

            <a href="{{ route('subscriptions', ['experience' => 'business']) }}" @if (request()->routeIs('subscriptions')) aria-current="page" @endif class="rounded-md px-3 py-2 text-sm font-semibold transition hover:bg-slate-100 hover:text-[#0F2486] {{ request()->routeIs('subscriptions') ? $primaryActiveClasses : '' }}">Subscription Plans</a>
            <a href="{{ route('about') }}" @if (request()->routeIs('about')) aria-current="page" @endif class="rounded-md px-3 py-2 text-sm font-semibold transition hover:bg-slate-100 hover:text-[#0F2486] {{ request()->routeIs('about') ? $primaryActiveClasses : '' }}">About</a>
            <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                <button type="button" class="flex items-center gap-1 rounded-md px-3 py-2 text-sm font-semibold transition hover:bg-slate-100 hover:text-[#0F2486] {{ $resourcesActive ? $primaryActiveClasses : '' }}" @click="open = !open" :aria-expanded="open" @if ($resourcesActive) aria-current="page" @endif>
                    Resources
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" /></svg>
                </button>
                <div x-cloak x-show="open" x-transition class="absolute right-0 top-full w-72 pt-3">
                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white p-2 shadow-xl">
                        <a href="{{ route('resources') }}" @if ($resourcesActive && ! $selectedResourceCategory) aria-current="page" @endif class="block rounded-lg px-4 py-3 text-sm font-semibold transition {{ $resourcesActive && ! $selectedResourceCategory ? $dropdownActiveClasses : 'text-[#0F2486] hover:bg-slate-50' }}">All Legal Resources</a>
                        @foreach ($resourceCategories as $categorySlug => $category)
                            <a href="{{ route('resources', ['category' => $categorySlug]) }}" @if ($selectedResourceCategory === $categorySlug) aria-current="page" @endif class="block rounded-lg px-4 py-2.5 text-sm transition {{ $selectedResourceCategory === $categorySlug ? $dropdownActiveClasses : 'hover:bg-slate-50' }}">{{ $category['label'] }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="relative ml-2" x-data="{ open: false }" @click.outside="open = false">
                <button type="button" class="flex items-center gap-2 rounded-md bg-[#B7791F] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#94600F]" @click="open = !open" :aria-expanded="open">
                    Consultation
                    <svg class="h-4 w-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" /></svg>
                </button>
                <div x-cloak x-show="open" x-transition class="absolute right-0 top-full w-72 pt-3">
                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white p-2 text-slate-800 shadow-xl">
                        <button type="button" data-consultation-trigger data-practice="immigration" @click="open = false" class="flex w-full items-center gap-3 rounded-lg px-4 py-3 text-left text-sm font-semibold transition hover:bg-slate-50 hover:text-[#0F2486]">
                            Immigration Consultation
                        </button>
                        <button type="button" data-consultation-trigger data-practice="privacy" @click="open = false" class="flex w-full items-center gap-3 rounded-lg px-4 py-3 text-left text-sm font-semibold transition hover:bg-slate-50 hover:text-[#0F2486]">
                            Privacy, Compliance & Audit Consultation
                        </button>
                        <div class="my-1 border-t border-slate-200"></div>
                        <button type="button" data-payment-trigger @click="open = false" class="flex w-full items-center gap-3 rounded-lg px-4 py-3 text-left text-sm font-semibold text-[#94600F] transition hover:bg-[#fbfaf6]">
                            Pay Online
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <button type="button" class="inline-flex items-center justify-center rounded-md border border-slate-300 p-2 text-[#0F2486] lg:hidden" @click="mobileNavigationOpen = !mobileNavigationOpen" :aria-expanded="mobileNavigationOpen" aria-controls="mobile-navigation" aria-label="Toggle navigation">
            <svg x-show="!mobileNavigationOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
            <svg x-cloak x-show="mobileNavigationOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12" /></svg>
        </button>
    </nav>

    <div id="mobile-navigation" x-cloak x-show="mobileNavigationOpen" x-transition class="max-h-[calc(100svh-6rem)] overflow-y-auto border-t border-slate-200 bg-white px-4 py-5 lg:hidden">
        <div class="mx-auto grid max-w-7xl gap-2">
            <a href="{{ route('home') }}" @if ($homeActive) aria-current="page" @endif class="rounded-md px-3 py-3 font-semibold hover:bg-slate-50 {{ $homeActive ? $primaryActiveClasses : '' }}">Home</a>

            <div class="rounded-lg border border-slate-200" x-data="{ practiceOpen: false }">
                <button
                    type="button"
                    class="flex w-full items-center justify-between rounded-md px-3 py-3 text-left font-semibold text-[#0F2486] hover:bg-slate-50 {{ $practiceActive ? $primaryActiveClasses : '' }}"
                    @click="practiceOpen = !practiceOpen"
                    :aria-expanded="practiceOpen"
                    aria-controls="mobile-practice-links"
                >
                    {{ $businessExperience ? 'Privacy, Compliance & Audit' : 'Immigration' }}
                    <svg class="h-5 w-5 transition-transform" :class="practiceOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" />
                    </svg>
                </button>

                <div id="mobile-practice-links" x-cloak x-show="practiceOpen" x-transition class="border-t border-slate-200 p-2">
                    @if ($businessExperience)
                        @foreach ([
                            ['privacy-compliance.data-privacy', 'Data Privacy'],
                            ['privacy-compliance.regulatory', 'Regulatory Compliance'],
                            ['privacy-compliance.healthcare', 'Healthcare Compliance'],
                            ['privacy-compliance.ai-governance', 'AI Governance'],
                            ['privacy-compliance.cybersecurity', 'Cybersecurity Legal Preparedness'],
                            ['privacy-compliance.contracts', 'Technology & Data Contracts'],
                        ] as [$routeName, $label])
                            <a href="{{ route($routeName) }}" @if (request()->routeIs($routeName)) aria-current="page" @endif class="block rounded-md px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs($routeName) ? $dropdownActiveClasses : 'text-slate-700 hover:bg-slate-50 hover:text-[#0F2486]' }}">{{ $label }}</a>
                        @endforeach
                    @else
                        @foreach ([
                            ['immigration.index', 'Immigration Overview'],
                            ['immigration.family', 'Family Immigration'],
                            ['immigration.adjustment', 'Adjustment of Status'],
                            ['immigration.naturalization', 'Naturalization'],
                            ['immigration.humanitarian', 'Humanitarian Immigration'],
                        ] as [$routeName, $label])
                            <a href="{{ route($routeName) }}" @if (request()->routeIs($routeName)) aria-current="page" @endif class="block rounded-md px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs($routeName) ? $dropdownActiveClasses : 'text-slate-700 hover:bg-slate-50 hover:text-[#0F2486]' }}">{{ $label }}</a>
                        @endforeach
                    @endif
                </div>
            </div>

            @if ($businessExperience)
                <div class="rounded-lg border border-slate-200" x-data="{ immigrationOpen: false }">
                    <button type="button" class="flex w-full items-center justify-between rounded-md px-3 py-3 text-left font-semibold text-[#0F2486] hover:bg-slate-50" @click="immigrationOpen = !immigrationOpen" :aria-expanded="immigrationOpen">
                        Immigration
                        <svg class="h-5 w-5 transition-transform" :class="immigrationOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" /></svg>
                    </button>
                    <div x-cloak x-show="immigrationOpen" x-transition class="border-t border-slate-200 p-2">
                        @foreach ([
                            ['immigration.index', 'Immigration Overview'],
                            ['immigration.family', 'Family Immigration'],
                            ['immigration.adjustment', 'Adjustment of Status'],
                            ['immigration.naturalization', 'Naturalization'],
                            ['immigration.humanitarian', 'Humanitarian Immigration'],
                        ] as [$routeName, $label])
                            <a href="{{ route($routeName, ['experience' => 'individual']) }}" class="block rounded-md px-3 py-2.5 text-sm hover:bg-slate-50">{{ $label }}</a>
                        @endforeach
                    </div>
                </div>
            @endif

            @unless ($businessExperience)
                <div class="rounded-lg border border-slate-200" x-data="{ complianceOpen: false }">
                    <button type="button" class="flex w-full items-center justify-between rounded-md px-3 py-3 text-left font-semibold text-[#0F2486] hover:bg-slate-50" @click="complianceOpen = !complianceOpen" :aria-expanded="complianceOpen">
                        Privacy, Compliance & Audit
                        <svg class="h-5 w-5 transition-transform" :class="complianceOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" /></svg>
                    </button>
                    <div x-cloak x-show="complianceOpen" x-transition class="border-t border-slate-200 p-2">
                        @foreach ([
                            ['privacy-compliance.data-privacy', 'Data Privacy'],
                            ['privacy-compliance.regulatory', 'Regulatory Compliance'],
                            ['privacy-compliance.healthcare', 'Healthcare Compliance'],
                            ['privacy-compliance.ai-governance', 'AI Governance'],
                            ['privacy-compliance.cybersecurity', 'Cybersecurity Legal Preparedness'],
                            ['privacy-compliance.contracts', 'Technology & Data Contracts'],
                        ] as [$routeName, $label])
                            <a href="{{ route($routeName, ['experience' => 'business']) }}" class="block rounded-md px-3 py-2.5 text-sm hover:bg-slate-50">{{ $label }}</a>
                        @endforeach
                    </div>
                </div>
            @endunless

            <a href="{{ route('subscriptions', ['experience' => 'business']) }}" @if (request()->routeIs('subscriptions')) aria-current="page" @endif class="rounded-md px-3 py-3 font-semibold hover:bg-slate-50 {{ request()->routeIs('subscriptions') ? $primaryActiveClasses : '' }}">Subscription Plans</a>
            <a href="{{ route('about') }}" @if (request()->routeIs('about')) aria-current="page" @endif class="rounded-md px-3 py-3 font-semibold hover:bg-slate-50 {{ request()->routeIs('about') ? $primaryActiveClasses : '' }}">About</a>
            <div class="rounded-lg border border-slate-200" x-data="{ resourcesOpen: false }">
                <button type="button" class="flex w-full items-center justify-between rounded-md px-3 py-3 text-left font-semibold hover:bg-slate-50 {{ $resourcesActive ? $primaryActiveClasses : '' }}" @click="resourcesOpen = !resourcesOpen" :aria-expanded="resourcesOpen">
                    Resources
                    <svg class="h-5 w-5 transition-transform" :class="resourcesOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" /></svg>
                </button>
                <div x-cloak x-show="resourcesOpen" x-transition class="border-t border-slate-200 p-2">
                    <a href="{{ route('resources') }}" @if ($resourcesActive && ! $selectedResourceCategory) aria-current="page" @endif class="block rounded-md px-3 py-2.5 text-sm font-semibold transition {{ $resourcesActive && ! $selectedResourceCategory ? $dropdownActiveClasses : 'text-[#0F2486] hover:bg-slate-50' }}">All Legal Resources</a>
                    @foreach ($resourceCategories as $categorySlug => $category)
                        <a href="{{ route('resources', ['category' => $categorySlug]) }}" @if ($selectedResourceCategory === $categorySlug) aria-current="page" @endif class="block rounded-md px-3 py-2.5 text-sm transition {{ $selectedResourceCategory === $categorySlug ? $dropdownActiveClasses : 'hover:bg-slate-50' }}">{{ $category['label'] }}</a>
                    @endforeach
                </div>
            </div>
            <div class="mt-2 rounded-lg border border-[#B7791F]/30" x-data="{ consultationOpen: false }">
                <button type="button" class="flex w-full items-center justify-between rounded-md bg-[#B7791F] px-4 py-3 text-left font-bold text-white" @click="consultationOpen = !consultationOpen" :aria-expanded="consultationOpen">
                    Consultation
                    <svg class="h-5 w-5 transition-transform" :class="consultationOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" /></svg>
                </button>
                <div x-cloak x-show="consultationOpen" x-transition class="grid gap-1 border-t border-slate-200 bg-white p-2">
                    <button type="button" data-consultation-trigger data-practice="immigration" @click="mobileNavigationOpen = false" class="rounded-md px-3 py-3 text-left text-sm font-semibold text-slate-700 hover:bg-slate-50">Immigration Consultation</button>
                    <button type="button" data-consultation-trigger data-practice="privacy" @click="mobileNavigationOpen = false" class="rounded-md px-3 py-3 text-left text-sm font-semibold text-slate-700 hover:bg-slate-50">Privacy, Compliance & Audit Consultation</button>
                    <button type="button" data-payment-trigger @click="mobileNavigationOpen = false" class="rounded-md border-t border-slate-200 px-3 py-3 text-left text-sm font-semibold text-[#94600F] hover:bg-[#fbfaf6]">Pay Online</button>
                </div>
            </div>
        </div>
    </div>
</header>
