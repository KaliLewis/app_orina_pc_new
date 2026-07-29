@extends('layouts.public')

@section('title', 'Privacy, Compliance & Audit Attorneys for Businesses | Orina Law P.C.')

@section(
    'meta_description',
    'Orina Law P.C. provides subscription-based privacy and compliance counsel, including data privacy, HIPAA, AI governance, contracts, vendor risk, training, and regulatory guidance.'
)

@section('content')
    @php
        $fallbackImage = config('site-images.professional_workspace');
        $landingServiceImages = \Illuminate\Support\Facades\Schema::hasTable('legal_services')
            ? \App\Models\LegalService::query()
                ->where('practice', 'privacy-compliance')
                ->get()
                ->mapWithKeys(fn (\App\Models\LegalService $service) => [
                    $service->route_name => $service->imageUrl('primary_image_path'),
                ])
            : collect();
    @endphp

    <div class="orina-home bg-[#F9FFFF]">
        <section class="relative overflow-hidden bg-[#0F2486] text-white" data-hero-carousel aria-label="Featured legal services">
            <div class="orina-hero-carousel-track" data-hero-track>
                <article class="orina-hero-carousel-slide is-active lg:min-h-[42rem] lg:grid-cols-[minmax(0,0.82fr)_minmax(0,1.18fr)]" data-hero-slide>
                    <div
                        class="relative order-1 min-h-[24rem] bg-cover bg-center lg:order-2 lg:min-h-full"
                        style="background-image: url('{{ config('site-images.privacy_compliance_hero') }}')"
                        role="img"
                        aria-label="Business leaders working with privacy and compliance counsel"
                    >
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0F2486]/25 via-transparent to-transparent lg:bg-gradient-to-r lg:from-[#0F2486]/15" aria-hidden="true"></div>
                    </div>

                    <div class="order-2 flex items-center px-4 pb-24 pt-12 sm:px-8 sm:pt-16 lg:order-1 lg:justify-end lg:px-12 lg:py-24 xl:px-16">
                        <div class="w-full max-w-xl">
                            <p class="text-xs font-bold uppercase text-[#D6A23A]">Privacy, Compliance & Audit Law</p>
                            <h1 class="mt-5 max-w-3xl font-serif text-4xl font-bold leading-[1.08] sm:text-5xl lg:text-6xl">
                                Your Outsourced Privacy & Compliance Legal Department
                            </h1>
                            <p class="mt-6 max-w-2xl text-lg leading-8 text-blue-100">
                                Orina Law P.C. provides subscription-based privacy and compliance counsel to startups, growing businesses, healthcare organizations, technology companies, professional service firms, and other organizations handling personal or regulated information.
                            </p>
                            <p class="mt-4 max-w-2xl leading-8 text-blue-100">
                                Clients receive attorney-led support for legal guidance, compliance program development, policy implementation, vendor risk, contracts, training, AI governance, incident preparedness, and executive reporting.
                            </p>
                            <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                                <button type="button" data-consultation-trigger data-practice="privacy" class="inline-flex items-center justify-center gap-2 rounded-md bg-[#B7791F] px-6 py-4 text-sm font-bold text-white transition hover:bg-[#94600F]">
                                    <x-icons.icon name="briefcase" />
                                    Consultation
                                </button>
                                <a href="{{ route('subscriptions') }}" class="inline-flex items-center justify-center gap-2 rounded-md border border-white/25 bg-white/10 px-6 py-4 text-sm font-bold text-white transition hover:bg-white/15">
                                    <x-icons.icon name="shield" />
                                    Subscriptions
                                </a>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="orina-hero-carousel-slide lg:min-h-[42rem] lg:grid-cols-[minmax(0,0.82fr)_minmax(0,1.18fr)]" data-hero-slide>
                    <div
                        class="relative order-1 min-h-[24rem] bg-cover bg-center lg:order-2 lg:min-h-full"
                        style="background-image: url('{{ config('site-images.immigration') }}')"
                        role="img"
                        aria-label="Family receiving guidance about their immigration options"
                    >
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0F2486]/25 via-transparent to-transparent lg:bg-gradient-to-r lg:from-[#0F2486]/15" aria-hidden="true"></div>
                    </div>

                    <div class="order-2 flex items-center px-4 pb-24 pt-12 sm:px-8 sm:pt-16 lg:order-1 lg:justify-end lg:px-12 lg:py-24 xl:px-16">
                        <div class="w-full max-w-xl">
                            <p class="text-xs font-bold uppercase text-[#D6A23A]">Immigration Law</p>
                            <h2 class="orina-immigration-hero-title mt-5 max-w-3xl font-serif font-bold">
                                Clear Guidance for Your Immigration Journey
                            </h2>
                            <p class="mt-6 max-w-2xl text-lg leading-8 text-blue-100">
                                Strategic immigration representation for individuals, families, professionals, and businesses navigating family petitions, adjustment of status, citizenship, and humanitarian matters.
                            </p>
                            <p class="mt-4 max-w-2xl leading-8 text-blue-100">
                                Understand the available path, prepare the right evidence, and move forward with practical guidance at every stage.
                            </p>
                            <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                                <a href="{{ route('immigration.index', ['experience' => 'individual']) }}" class="inline-flex items-center justify-center gap-2 rounded-md bg-[#B7791F] px-6 py-4 text-sm font-bold text-white transition hover:bg-[#94600F]">
                                    Immigration Overview
                                    <span aria-hidden="true">→</span>
                                </a>
                                <button type="button" data-consultation-trigger data-practice="immigration" class="inline-flex items-center justify-center gap-2 rounded-md border border-white/25 bg-white/10 px-6 py-4 text-sm font-bold text-white transition hover:bg-white/15">
                                    <x-icons.icon name="briefcase" />
                                    Immigration Consultation
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            </div>

            <div class="absolute bottom-5 left-1/2 z-10 flex -translate-x-1/2 items-center gap-3 rounded-full border border-white/15 bg-[#07144F]/80 px-3 py-2 shadow-lg backdrop-blur">
                <button type="button" data-hero-previous class="inline-flex h-9 w-9 items-center justify-center rounded-full text-white transition hover:bg-white/15" aria-label="Previous hero slide">
                    <span aria-hidden="true">←</span>
                </button>
                <div class="flex items-center gap-2" data-hero-dots></div>
                <button type="button" data-hero-next class="inline-flex h-9 w-9 items-center justify-center rounded-full text-white transition hover:bg-white/15" aria-label="Next hero slide">
                    <span aria-hidden="true">→</span>
                </button>
            </div>
        </section>

        <section class="bg-white py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="max-w-3xl">
                    <p class="text-xs font-bold uppercase text-[#B7791F]">Service areas</p>
                    <h2 class="mt-3 font-serif text-3xl font-bold leading-tight text-slate-950 sm:text-4xl">
                        Legal support organized by business risk area.
                    </h2>
                    <p class="mt-5 leading-8 text-slate-600">
                        We help organizations understand their obligations, build workable compliance programs, manage legal risk, and make informed decisions as privacy and technology rules evolve.
                    </p>
                </div>

                <div class="mt-12 rounded-2xl border border-slate-200/80 bg-gradient-to-br from-white via-[#F9FFFF] to-[#EEF3FF] p-4 shadow-[0_24px_70px_rgba(15,36,134,0.10)] sm:p-6 lg:p-8" data-service-carousel>
                    <div
                        class="orina-carousel-track snap-x snap-mandatory gap-6 overflow-x-auto pb-5"
                        data-carousel-track
                        tabindex="0"
                        aria-label="Privacy, compliance and audit service areas"
                    >
                        @foreach ([
                            ['route' => 'privacy-compliance.data-privacy', 'image' => config('service-images.Data Privacy.primary'), 'title' => 'Data Privacy', 'text' => 'Privacy programs, notices, data inventories, retention, consumer requests, transfers, and privacy-by-design guidance.'],
                            ['route' => 'privacy-compliance.regulatory', 'image' => config('service-images.Regulatory Compliance.primary'), 'title' => 'Regulatory Compliance', 'text' => 'Risk assessments, policies, monitoring, audit readiness, corrective actions, reporting, and training.'],
                            ['route' => 'privacy-compliance.healthcare', 'image' => config('service-images.Healthcare Privacy and Compliance.primary'), 'title' => 'Healthcare Privacy and Compliance', 'text' => 'HIPAA guidance, business associate agreements, workforce training, vendor compliance, and breach preparedness.'],
                            ['route' => 'privacy-compliance.ai-governance', 'image' => config('service-images.Artificial Intelligence Governance.primary'), 'title' => 'Artificial Intelligence Governance', 'text' => 'AI policies, governance frameworks, risk assessments, vendor review, training, and accountability procedures.'],
                            ['route' => 'privacy-compliance.cybersecurity', 'image' => config('service-images.Cybersecurity Legal Preparedness.primary'), 'title' => 'Cybersecurity Legal Preparedness', 'text' => 'Incident planning, breach legal analysis, notification guidance, tabletop exercises, and legal remediation.'],
                            ['route' => 'privacy-compliance.contracts', 'image' => config('service-images.Technology and Data Contracts.primary'), 'title' => 'Technology and Data Contracts', 'text' => 'Data processing agreements, SaaS agreements, vendor terms, privacy addenda, licensing, and cross-border provisions.'],
                        ] as $service)
                            <a href="{{ route($service['route']) }}" class="orina-card-hover group flex w-full snap-start flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-[0_14px_35px_rgba(15,23,42,0.08)]">
                                <span class="orina-image-frame block aspect-[16/9] rounded-none">
                                    <x-public.responsive-image :src="$landingServiceImages->get($service['route']) ?: $service['image']" :alt="$service['title'] . ' legal service'" :fallback="$fallbackImage" loading="lazy" class="transition duration-500 group-hover:scale-105" />
                                </span>
                                <span class="flex flex-1 flex-col p-5 sm:p-7 lg:p-8">
                                    <span class="mb-5 h-1 w-12 rounded-full bg-[#D6A23A]" aria-hidden="true"></span>
                                    <span class="block font-serif text-2xl font-bold leading-snug text-slate-950">{{ $service['title'] }}</span>
                                    <span class="mt-4 block text-base leading-7 text-slate-600">{{ $service['text'] }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-5 grid grid-cols-[3rem_1fr_3rem] items-center gap-4">
                        <button type="button" data-carousel-previous class="inline-flex h-12 w-12 items-center justify-center rounded-full border border-slate-300 bg-white text-[#0F2486] transition hover:border-[#0F2486] hover:bg-[#0F2486] hover:text-white disabled:cursor-not-allowed disabled:opacity-35" aria-label="Previous service">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 19-7-7 7-7" /></svg>
                        </button>

                        <div class="flex items-center justify-center gap-2" data-carousel-dots aria-label="Choose a service slide"></div>

                        <button type="button" data-carousel-next class="inline-flex h-12 w-12 items-center justify-center rounded-full border border-slate-300 bg-white text-[#0F2486] transition hover:border-[#0F2486] hover:bg-[#0F2486] hover:text-white disabled:cursor-not-allowed disabled:opacity-35" aria-label="Next service">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7" /></svg>
                        </button>
                    </div>

                    <div class="mt-8 flex flex-col justify-center gap-3 border-t border-slate-200 pt-7 sm:flex-row">
                        <a href="{{ route('subscriptions') }}" class="inline-flex items-center justify-center gap-2 rounded-md bg-[#0F2486] px-7 py-4 text-sm font-bold text-white transition hover:bg-[#223389]">
                            <x-icons.icon name="shield" />
                            Compliance Subscription Plans
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="overflow-hidden bg-gradient-to-br from-[#07144F] via-[#0F2486] to-[#223389] py-20 text-white sm:py-24">
            <div class="pointer-events-none absolute -left-32 top-1/2 h-96 w-96 -translate-y-1/2 rounded-full border border-white/10" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-24 -top-32 h-80 w-80 rounded-full bg-[#D6A23A]/10 blur-3xl" aria-hidden="true"></div>

            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid overflow-hidden rounded-2xl border border-white/15 bg-white/[0.07] shadow-[0_28px_80px_rgba(3,10,45,0.35)] backdrop-blur-sm lg:grid-cols-[0.88fr_1.12fr]">
                    <div class="flex flex-col justify-center border-b border-white/15 p-7 sm:p-10 lg:border-b-0 lg:border-r lg:p-14">
                        <div class="flex items-center gap-3">
                            <span class="h-px w-10 bg-[#D6A23A]" aria-hidden="true"></span>
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#D6A23A]">Operating model</p>
                        </div>

                        <h2 class="mt-5 max-w-3xl font-serif text-3xl font-bold leading-tight sm:text-4xl">
                            Recurring legal judgment inside ongoing compliance work.
                        </h2>

                        <p class="mt-6 max-w-xl leading-8 text-blue-100">
                            The subscription model is designed for organizations that need a coordinated team, defined deliverables, legal leadership, and predictable access rather than one-off document review.
                        </p>

                        <button type="button" data-payment-trigger class="mt-8 hidden w-fit items-center justify-center gap-3 rounded-md bg-[#B7791F] px-7 py-4 text-sm font-bold text-white shadow-[0_12px_30px_rgba(3,10,45,0.25)] transition hover:bg-[#D6A23A] hover:text-[#07144F] lg:inline-flex">
                            Pay Online
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M5 6h14a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Zm3 8h2" /></svg>
                        </button>

                    </div>

                    <div class="grid gap-px bg-white/15 sm:grid-cols-2">
                        @foreach ([
                                ['number' => '01', 'title' => 'Program architecture', 'text' => 'Policies, workflows, training, and records that support repeatable compliance.'],
                                ['number' => '02', 'title' => 'Contract and vendor review', 'text' => 'Legal review for data, technology, healthcare, and vendor obligations.'],
                                ['number' => '03', 'title' => 'Executive reporting', 'text' => 'Plain-language reporting for leadership, board, and operational stakeholders.'],
                                ['number' => '04', 'title' => 'Incident readiness', 'text' => 'Legal preparedness before security, privacy, or regulatory issues escalate.'],
                            ] as $item)
                            <article class="group bg-[#0C2078]/95 p-7 transition hover:bg-[#132C91] sm:p-8">
                                <span class="text-xs font-bold tracking-[0.18em] text-[#D6A23A]">{{ $item['number'] }}</span>
                                <h3 class="mt-5 font-serif text-xl font-bold">{{ $item['title'] }}</h3>
                                <p class="mt-3 text-sm leading-7 text-blue-100">{{ $item['text'] }}</p>
                            </article>
                        @endforeach
                    </div>

                    <div class="border-t border-white/15 bg-[#0C2078]/95 p-7 lg:hidden">
                        <button type="button" data-payment-trigger class="inline-flex w-full items-center justify-center gap-3 rounded-md bg-[#B7791F] px-7 py-4 text-sm font-bold text-white shadow-[0_12px_30px_rgba(3,10,45,0.25)] transition hover:bg-[#D6A23A] hover:text-[#07144F]">
                            Pay Online
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M5 6h14a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Zm3 8h2" /></svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white py-20 sm:py-24">
            <div class="mx-auto max-w-7xl space-y-10 px-4 sm:px-6 lg:px-8">
                <article class="relative grid overflow-hidden rounded-2xl border border-slate-200/80 bg-gradient-to-br from-white via-[#F9FFFF] to-[#EEF3FF] shadow-[0_24px_70px_rgba(15,36,134,0.12)] lg:grid-cols-[1.05fr_0.95fr]">
                    <div class="pointer-events-none absolute -bottom-32 -left-32 h-72 w-72 rounded-full bg-[#0F2486]/5 blur-2xl" aria-hidden="true"></div>

                    <div class="relative order-2 flex flex-col justify-center p-7 sm:p-10 lg:order-1 lg:p-14">
                        <div class="flex items-center gap-3">
                            <span class="h-px w-10 bg-[#B7791F]" aria-hidden="true"></span>
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#B7791F]">Legal service scope</p>
                        </div>
                        <h2 class="mt-5 font-serif text-3xl font-bold text-slate-950">
                            A law firm first.
                        </h2>

                        <div class="mt-6 border-l-4 border-[#D6A23A] pl-5">
                            <p class="leading-8 text-slate-700">
                                Orina Law P.C. provides legal and compliance guidance. The firm is not a cybersecurity engineering, penetration-testing, digital-forensics, or managed-security company.
                            </p>
                            <p class="mt-4 leading-8 text-slate-600">
                                Orina Law P.C. provides virtual privacy and compliance counsel to businesses across the United States. Legal services are provided subject to attorney licensing requirements, applicable professional-responsibility rules, the governing law, and the scope of each engagement.
                            </p>
                        </div>

                        <a href="{{ route('about') }}" class="mt-8 inline-flex w-fit items-center justify-center gap-3 rounded-md bg-[#0F2486] px-7 py-4 text-sm font-bold text-white shadow-[0_12px_28px_rgba(15,36,134,0.20)] transition hover:bg-[#223389]">
                            About the Firm
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>

                    <div class="orina-image-frame order-1 min-h-72 rounded-none lg:order-2 lg:min-h-[34rem]">
                        <x-public.responsive-image
                            :src="config('site-images.legal_documents')"
                            alt="Legal documents representing attorney-led privacy and compliance guidance"
                            :fallback="$fallbackImage"
                            loading="lazy"
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-[#07144F]/30 via-transparent to-transparent lg:bg-gradient-to-l lg:from-transparent lg:to-[#0F2486]/10" aria-hidden="true"></div>
                    </div>
                </article>

                <article class="grid overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-[0_24px_70px_rgba(15,36,134,0.12)] lg:grid-cols-[0.78fr_1.22fr]">
                    <div class="orina-image-frame relative min-h-80 rounded-none lg:min-h-full">
                        <x-public.responsive-image
                            :src="asset('images/home/industries-we-serve.webp')"
                            alt="Business leaders receiving cross-industry legal and compliance guidance"
                            :fallback="$fallbackImage"
                            loading="lazy"
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-[#07144F]/80 via-[#0F2486]/15 to-transparent" aria-hidden="true"></div>
                        <div class="absolute inset-x-0 bottom-0 p-7 text-white sm:p-9">
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#D6A23A]">Cross-industry counsel</p>
                            <p class="mt-3 max-w-md font-serif text-2xl font-bold leading-tight">
                                Legal guidance shaped around the information, operations, and risks that matter to your organization.
                            </p>
                        </div>
                    </div>

                    <div class="relative overflow-hidden bg-gradient-to-br from-white via-[#F9FFFF] to-[#EEF3FF] p-7 sm:p-10 lg:p-12">
                        <div class="pointer-events-none absolute -right-20 -top-20 h-56 w-56 rounded-full bg-[#D6A23A]/10 blur-3xl" aria-hidden="true"></div>

                        <div class="relative flex items-center gap-3">
                            <span class="h-px w-10 bg-[#B7791F]" aria-hidden="true"></span>
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#B7791F]">Industries we serve</p>
                        </div>
                        <h2 class="relative mt-5 max-w-3xl font-serif text-3xl font-bold text-slate-950">
                            Organized around regulated information and operational risk.
                        </h2>
                        <p class="relative mt-5 max-w-3xl leading-8 text-slate-600">
                            We tailor privacy, compliance, governance, and contract support to the client’s industry, business model, information practices, and regulatory environment.
                        </p>

                        <div class="relative mt-7 grid gap-3 sm:grid-cols-2">
                            @foreach ([
                                    'Healthcare and health technology',
                                    'Artificial intelligence companies',
                                    'SaaS and software companies',
                                    'Professional service firms',
                                    'Financial services and fintech',
                                    'Insurance',
                                    'E-commerce and digital platforms',
                                    'Marketing and advertising companies',
                                    'Nonprofit organizations',
                                    'Educational organizations',
                                    'Staffing and human-resource companies',
                                    'Businesses operating between the United States and Africa',
                                ] as $industry)
                                <div class="group flex min-h-14 items-center gap-3 rounded-lg border border-slate-200/90 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-[0_5px_16px_rgba(15,23,42,0.04)] transition hover:border-[#B7791F]/50 hover:shadow-[0_8px_22px_rgba(15,36,134,0.09)]">
                                    <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#B7791F]/10 text-[#94600F] transition group-hover:bg-[#B7791F] group-hover:text-white" aria-hidden="true">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="m5 12 4 4L19 6" /></svg>
                                    </span>
                                    <span>{{ $industry }}</span>
                                </div>
                            @endforeach
                        </div>

                        <button type="button" data-consultation-trigger data-practice="privacy" class="relative mt-8 inline-flex w-full items-center justify-center gap-2 rounded-md bg-[#0F2486] px-6 py-4 text-sm font-bold text-white shadow-[0_12px_28px_rgba(15,36,134,0.18)] transition hover:bg-[#223389] sm:w-fit">
                            <x-icons.icon name="briefcase" />
                            Schedule a Privacy, Compliance & Audit Consultation
                        </button>
                    </div>
                </article>
            </div>
        </section>

    </div>
@endsection
