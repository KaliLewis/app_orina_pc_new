<header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur">
    <div class="bg-[#0F2486] text-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-2 text-xs sm:px-6 lg:px-8">
            <p class="hidden sm:block">
                Immigration, Privacy & Compliance Counsel
            </p>

            <div class="ml-auto flex items-center gap-4">
                <a href="tel:+16177819054" class="transition hover:text-[#D6A23A]">
                    +1 (617) 781-9054
                </a>

                <a href="mailto:info@orinalaw.com" class="hidden transition hover:text-[#D6A23A] md:inline">
                    info@orinalaw.com
                </a>
            </div>
        </div>
    </div>

    <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8"
        aria-label="Primary navigation">
        <a href="{{ route('home') }}" class="shrink-0" aria-label="Orina Law P.C. home">
            <img src="{{ asset('images/brand/orina-law-logo.png') }}" alt="Orina Law P.C."
                class="h-12 w-auto object-contain sm:h-14">
        </a>

        <div class="hidden items-center gap-1 lg:flex">
            <a href="{{ route('home') }}"
                class="rounded-md px-3 py-2 text-sm font-semibold transition hover:bg-slate-100 hover:text-[#0F2486]">
                Home
            </a>

            <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                <button type="button"
                    class="flex items-center gap-1 rounded-md px-3 py-2 text-sm font-semibold transition hover:bg-slate-100 hover:text-[#0F2486]"
                    @click="open = !open" :aria-expanded="open">
                    Immigration

                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" />
                    </svg>
                </button>

                <div x-cloak x-show="open" x-transition class="absolute left-0 top-full w-72 pt-3">
                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white p-2 shadow-xl">
                        <a href="{{ route('immigration.index') }}"
                            class="block rounded-lg px-4 py-3 text-sm font-semibold text-[#0F2486] hover:bg-slate-50">
                            Immigration Overview
                        </a>

                        <a href="{{ route('immigration.family') }}"
                            class="block rounded-lg px-4 py-2 text-sm hover:bg-slate-50">
                            Family Immigration
                        </a>

                        <a href="{{ route('immigration.adjustment') }}"
                            class="block rounded-lg px-4 py-2 text-sm hover:bg-slate-50">
                            Adjustment of Status
                        </a>

                        <a href="{{ route('immigration.naturalization') }}"
                            class="block rounded-lg px-4 py-2 text-sm hover:bg-slate-50">
                            Naturalization
                        </a>

                        <a href="{{ route('immigration.humanitarian') }}"
                            class="block rounded-lg px-4 py-2 text-sm hover:bg-slate-50">
                            Humanitarian Immigration
                        </a>
                    </div>
                </div>
            </div>

            <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                <button type="button"
                    class="flex items-center gap-1 rounded-md px-3 py-2 text-sm font-semibold transition hover:bg-slate-100 hover:text-[#0F2486]"
                    @click="open = !open" :aria-expanded="open">
                    Privacy & Compliance

                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" />
                    </svg>
                </button>

                <div x-cloak x-show="open" x-transition class="absolute left-0 top-full w-80 pt-3">
                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white p-2 shadow-xl">
                        <a href="{{ route('privacy-compliance.index') }}"
                            class="block rounded-lg px-4 py-3 text-sm font-semibold text-[#0F2486] hover:bg-slate-50">
                            Privacy & Compliance Overview
                        </a>

                        <a href="{{ route('privacy-compliance.data-privacy') }}"
                            class="block rounded-lg px-4 py-2 text-sm hover:bg-slate-50">
                            Data Privacy
                        </a>

                        <a href="{{ route('privacy-compliance.regulatory') }}"
                            class="block rounded-lg px-4 py-2 text-sm hover:bg-slate-50">
                            Regulatory Compliance
                        </a>

                        <a href="{{ route('privacy-compliance.healthcare') }}"
                            class="block rounded-lg px-4 py-2 text-sm hover:bg-slate-50">
                            Healthcare Compliance
                        </a>

                        <a href="{{ route('privacy-compliance.ai-governance') }}"
                            class="block rounded-lg px-4 py-2 text-sm hover:bg-slate-50">
                            AI Governance
                        </a>

                        <a href="{{ route('privacy-compliance.cybersecurity') }}"
                            class="block rounded-lg px-4 py-2 text-sm hover:bg-slate-50">
                            Cybersecurity Legal Preparedness
                        </a>

                        <a href="{{ route('privacy-compliance.contracts') }}"
                            class="block rounded-lg px-4 py-2 text-sm hover:bg-slate-50">
                            Technology & Data Contracts
                        </a>
                    </div>
                </div>
            </div>

            <a href="{{ route('subscriptions') }}"
                class="rounded-md px-3 py-2 text-sm font-semibold transition hover:bg-slate-100 hover:text-[#0F2486]">
                Subscription Plans
            </a>

            <a href="{{ route('about') }}"
                class="rounded-md px-3 py-2 text-sm font-semibold transition hover:bg-slate-100 hover:text-[#0F2486]">
                About
            </a>

            <a href="{{ route('resources') }}"
                class="rounded-md px-3 py-2 text-sm font-semibold transition hover:bg-slate-100 hover:text-[#0F2486]">
                Resources
            </a>

            <div class="relative ml-2" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                <button type="button"
                    class="flex items-center gap-1 rounded-md bg-[#B7791F] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#94600F] focus:outline-none focus:ring-2 focus:ring-[#B7791F] focus:ring-offset-2"
                    @click="open = !open" :aria-expanded="open">
                    Contact

                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" />
                    </svg>
                </button>

                <div x-cloak x-show="open" x-transition class="absolute right-0 top-full w-80 pt-3">
                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white p-3 shadow-xl">
                        <button type="button" data-consultation-trigger data-practice="immigration"
                            class="flex w-full items-start gap-3 rounded-lg px-4 py-3 text-left hover:bg-slate-50">
                            <span class="mt-1 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#0F2486]/10 text-[#0F2486]">
                                <x-icons.icon name="family" class="h-5 w-5" />
                            </span>

                            <span>
                                <span class="block text-sm font-bold text-slate-950">Immigration Consultation</span>
                                <span class="mt-1 block text-xs leading-5 text-slate-500">Family, status, citizenship, and humanitarian matters.</span>
                            </span>
                        </button>

                        <button type="button" data-consultation-trigger data-practice="privacy"
                            class="mt-1 flex w-full items-start gap-3 rounded-lg px-4 py-3 text-left hover:bg-slate-50">
                            <span class="mt-1 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#B7791F]/10 text-[#B7791F]">
                                <x-icons.icon name="briefcase" class="h-5 w-5" />
                            </span>

                            <span>
                                <span class="block text-sm font-bold text-slate-950">Privacy & Compliance Consultation</span>
                                <span class="mt-1 block text-xs leading-5 text-slate-500">Business privacy, compliance, AI, contracts, and subscriptions.</span>
                            </span>
                        </button>

                    </div>
                </div>
            </div>
        </div>

        <button type="button"
            class="inline-flex items-center justify-center rounded-md border border-slate-300 p-2 text-[#0F2486] lg:hidden"
            @click="mobileNavigationOpen = !mobileNavigationOpen" :aria-expanded="mobileNavigationOpen"
            aria-controls="mobile-navigation" aria-label="Toggle navigation">
            <svg x-show="!mobileNavigationOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>

            <svg x-cloak x-show="mobileNavigationOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </nav>

    <div id="mobile-navigation" x-cloak x-show="mobileNavigationOpen" x-transition
        class="border-t border-slate-200 bg-white px-4 py-5 lg:hidden">
        <div class="mx-auto grid max-w-7xl gap-2">
            <a href="{{ route('home') }}" class="rounded-md px-3 py-3 font-semibold hover:bg-slate-50">
                Home
            </a>

            <a href="{{ route('immigration.index') }}"
                class="rounded-md px-3 py-3 font-semibold text-[#0F2486] hover:bg-slate-50">
                Immigration
            </a>

            <a href="{{ route('privacy-compliance.index') }}"
                class="rounded-md px-3 py-3 font-semibold text-[#0F2486] hover:bg-slate-50">
                Privacy & Compliance
            </a>

            <a href="{{ route('subscriptions') }}" class="rounded-md px-3 py-3 font-semibold hover:bg-slate-50">
                Subscription Plans
            </a>

            <a href="{{ route('about') }}" class="rounded-md px-3 py-3 font-semibold hover:bg-slate-50">
                About
            </a>

            <a href="{{ route('resources') }}" class="rounded-md px-3 py-3 font-semibold hover:bg-slate-50">
                Resources
            </a>

            <div class="mt-2 rounded-lg border border-slate-200 p-3" x-data="{ contactOpen: false }">
                <button type="button"
                    class="flex w-full items-center justify-between rounded-md bg-[#B7791F] px-4 py-3 font-bold text-white"
                    @click="contactOpen = !contactOpen" :aria-expanded="contactOpen">
                    Contact

                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" />
                    </svg>
                </button>

                <div x-cloak x-show="contactOpen" x-transition class="mt-3 grid gap-2">
                    <button type="button" data-consultation-trigger data-practice="immigration"
                        class="rounded-md bg-[#0F2486] px-4 py-3 text-left text-sm font-bold text-white">
                        Immigration Consultation
                    </button>

                    <button type="button" data-consultation-trigger data-practice="privacy"
                        class="rounded-md bg-[#B7791F] px-4 py-3 text-left text-sm font-bold text-white">
                        Privacy & Compliance Consultation
                    </button>

                </div>
            </div>
        </div>
    </div>
</header>
