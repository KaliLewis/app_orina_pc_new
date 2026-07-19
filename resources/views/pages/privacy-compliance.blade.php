@extends('layouts.public')

@section('title', 'Privacy & Compliance Attorneys for Businesses | Orina Law P.C.')

@section(
    'meta_description',
    'Orina Law P.C. provides subscription-based privacy and compliance counsel, including data privacy, HIPAA, AI governance, contracts, vendor risk, training, and regulatory guidance.'
)

@section('content')
    @php
        $fallbackImage = asset('images/placeholders/legal-placeholder.webp');
    @endphp

    <div class="orina-home bg-[#F9FFFF]">
        <section class="relative overflow-hidden bg-[#0F2486] text-white">
            <div class="absolute right-0 top-0 h-full w-1/3 bg-[#D6A23A]/10" aria-hidden="true"></div>

            <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-4 py-20 sm:px-6 sm:py-24 lg:grid-cols-[0.9fr_1.1fr] lg:px-8 lg:py-28">
                <div>
                    <p class="text-xs font-bold uppercase text-[#D6A23A]">
                        Privacy & Compliance Law
                    </p>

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
                            Privacy & Compliance Consultation
                        </button>

                        <a href="{{ route('subscriptions') }}" class="inline-flex items-center justify-center gap-2 rounded-md border border-white/25 bg-white/10 px-6 py-4 text-sm font-bold text-white transition hover:bg-white/15">
                            <x-icons.icon name="shield" />
                            Review Subscription Plans
                        </a>
                    </div>
                </div>

                <div class="rounded-lg border border-white/15 bg-white/10 p-4 shadow-2xl">
                    <div class="orina-image-frame aspect-[14/9] border border-white/10">
                        <x-public.responsive-image
                            :src="asset('images/home/privacy-compliance-placeholder.webp')"
                            alt="Privacy and compliance legal review placeholder"
                            :fallback="$fallbackImage"
                            loading="eager"
                        />
                    </div>

                    <p class="mt-4 rounded-lg border border-white/15 bg-white/10 p-5 text-sm leading-7 text-blue-100">
                        Representation begins only after consultation, conflict review, scope review, engagement approval, and a signed engagement agreement.
                    </p>
                </div>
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
                        The landing page gives a clear map of the practice. Detailed service lists live on the individual pages in the navigation so the main page stays readable.
                    </p>
                </div>

                <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ([
                            ['route' => 'privacy-compliance.data-privacy', 'icon' => 'lock', 'title' => 'Data Privacy', 'text' => 'Privacy programs, notices, data inventories, retention, consumer requests, transfers, and privacy-by-design guidance.'],
                            ['route' => 'privacy-compliance.regulatory', 'icon' => 'scale', 'title' => 'Regulatory Compliance', 'text' => 'Risk assessments, policies, monitoring, audit readiness, corrective actions, reporting, and training.'],
                            ['route' => 'privacy-compliance.healthcare', 'icon' => 'shield', 'title' => 'Healthcare Privacy and Compliance', 'text' => 'HIPAA guidance, business associate agreements, workforce training, vendor compliance, and breach preparedness.'],
                            ['route' => 'privacy-compliance.ai-governance', 'icon' => 'spark', 'title' => 'Artificial Intelligence Governance', 'text' => 'AI policies, governance frameworks, risk assessments, vendor review, training, and accountability procedures.'],
                            ['route' => 'privacy-compliance.cybersecurity', 'icon' => 'lock', 'title' => 'Cybersecurity Legal Preparedness', 'text' => 'Incident planning, breach legal analysis, notification guidance, tabletop exercises, and legal remediation.'],
                            ['route' => 'privacy-compliance.contracts', 'icon' => 'briefcase', 'title' => 'Technology and Data Contracts', 'text' => 'Data processing agreements, SaaS agreements, vendor terms, privacy addenda, licensing, and cross-border provisions.'],
                        ] as $service)
                        <a href="{{ route($service['route']) }}" class="orina-card-hover group rounded-lg border border-slate-200 bg-[#F9FFFF] p-6">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-lg bg-[#0F2486]/10 text-[#0F2486]">
                                <x-icons.icon :name="$service['icon']" />
                            </span>

                            <h3 class="mt-6 font-serif text-xl font-bold leading-snug text-slate-950">
                                {{ $service['title'] }}
                            </h3>

                            <p class="mt-4 text-sm leading-7 text-slate-600">
                                {{ $service['text'] }}
                            </p>

                            <p class="mt-6 text-sm font-bold text-[#B7791F]">
                                View service details
                                <span class="inline-block transition-transform group-hover:translate-x-1" aria-hidden="true">→</span>
                            </p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="bg-[#0F2486] py-20 text-white sm:py-24">
            <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-[0.92fr_1.08fr] lg:px-8">
                <div>
                    <p class="text-xs font-bold uppercase text-[#D6A23A]">Operating model</p>
                    <h2 class="mt-4 max-w-3xl font-serif text-3xl font-bold leading-tight sm:text-4xl">
                        Recurring legal judgment inside ongoing compliance work.
                    </h2>

                    <p class="mt-5 leading-8 text-blue-100">
                        The subscription model is designed for organizations that need a coordinated team, defined deliverables, legal leadership, and predictable access rather than one-off document review.
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ([
                            ['title' => 'Program architecture', 'text' => 'Policies, workflows, training, and records that support repeatable compliance.'],
                            ['title' => 'Contract and vendor review', 'text' => 'Legal review for data, technology, healthcare, and vendor obligations.'],
                            ['title' => 'Executive reporting', 'text' => 'Plain-language reporting for leadership, board, and operational stakeholders.'],
                            ['title' => 'Incident readiness', 'text' => 'Legal preparedness before security, privacy, or regulatory issues escalate.'],
                        ] as $item)
                        <article class="rounded-lg border border-white/15 bg-white/10 p-6">
                            <h3 class="font-serif text-xl font-bold">{{ $item['title'] }}</h3>
                            <p class="mt-3 text-sm leading-7 text-blue-100">{{ $item['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="bg-[#F5F7FB] py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="max-w-3xl">
                    <p class="text-xs font-bold uppercase text-[#B7791F]">Leadership</p>
                    <h2 class="mt-3 font-serif text-3xl font-bold leading-tight text-slate-950 sm:text-4xl">
                        Privacy and compliance leadership for legal, operational, and executive decisions.
                    </h2>
                </div>

                <div class="mt-12 grid gap-6">
                    @foreach ([
                            [
                                'name' => 'Dr. Jephnei Orina',
                                'title' => 'Founder and Managing Privacy & Compliance Attorney',
                                'summary' => 'Dr. Orina leads the firm’s privacy and compliance legal practice with a background spanning data privacy, regulatory compliance, international business law, commercial transactions, legal risk management, cross-border matters, and executive legal guidance.',
                                'points' => ['Licensed in Texas, Massachusetts, and Kenya', 'S.J.D. focused on data privacy', 'Certified Information Privacy Professional (CIPP/US)'],
                            ],
                            [
                                'name' => 'Winny Koech',
                                'title' => 'Director of Privacy & Compliance',
                                'summary' => 'Winny supports global privacy programs and compliance operations across GDPR, CCPA/CPRA, HIPAA, GLBA, AI governance, privacy by design, data mapping, vendor risk, incident response, privacy training, and executive reporting.',
                                'points' => ['CIPP/E, CIPP/US, CIPM, AIGP', 'LL.M. in Cybersecurity Law and Policy', 'Kenyan Bar License'],
                            ],
                        ] as $leader)
                        <article class="rounded-lg border border-slate-200 bg-white p-7 shadow-sm">
                            <div class="grid gap-6 md:grid-cols-[9rem_1fr]">
                                <div class="orina-image-frame h-36 w-36 border border-slate-200">
                                    <x-public.responsive-image
                                        :src="asset('images/home/legal-consultation-placeholder.webp')"
                                        :alt="$leader['name'] . ' professional headshot placeholder'"
                                        :fallback="$fallbackImage"
                                        loading="eager"
                                    />
                                </div>

                                <div>
                                    <h3 class="font-serif text-2xl font-bold text-slate-950">{{ $leader['name'] }}</h3>
                                    <p class="mt-2 text-sm font-bold text-[#B7791F]">{{ $leader['title'] }}</p>
                                    <p class="mt-5 max-w-4xl leading-8 text-slate-600">{{ $leader['summary'] }}</p>

                                    <ul class="mt-6 grid gap-3 text-sm text-slate-700 sm:grid-cols-3">
                                        @foreach ($leader['points'] as $point)
                                            <li class="rounded-lg border border-[#D6A23A]/35 bg-[#fbfaf6] p-4 font-semibold leading-6">
                                                {{ $point }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="bg-white py-20 sm:py-24">
            <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[0.9fr_1.1fr] lg:px-8">
                <article class="rounded-lg border border-slate-200 bg-[#F9FFFF] p-7">
                    <p class="text-xs font-bold uppercase text-[#B7791F]">Legal service scope</p>
                    <h2 class="mt-3 font-serif text-2xl font-bold text-slate-950">
                        A law firm first.
                    </h2>
                    <p class="mt-5 leading-8 text-slate-600">
                        Orina Law P.C. provides legal and compliance guidance. The firm is not a cybersecurity engineering, penetration-testing, digital-forensics, or managed-security company.
                    </p>
                    <p class="mt-4 leading-8 text-slate-600">
                        Orina Law P.C. provides virtual privacy and compliance counsel to businesses across the United States. Legal services are provided subject to attorney licensing requirements, applicable professional-responsibility rules, the governing law, and the scope of each engagement.
                    </p>
                </article>

                <article class="rounded-lg border border-slate-200 bg-white p-7 shadow-sm">
                    <p class="text-xs font-bold uppercase text-[#B7791F]">Industries we serve</p>
                    <h2 class="mt-3 font-serif text-2xl font-bold text-slate-950">
                        Organized around regulated information and operational risk.
                    </h2>

                    <div class="mt-6 grid gap-3 sm:grid-cols-2">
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
                            <div class="rounded-md border border-slate-200 bg-[#F9FFFF] px-4 py-3 text-sm font-semibold text-slate-700">
                                {{ $industry }}
                            </div>
                        @endforeach
                    </div>

                    <button type="button" data-consultation-trigger data-practice="privacy" class="mt-7 inline-flex items-center justify-center gap-2 rounded-md bg-[#B7791F] px-6 py-4 text-sm font-bold text-white transition hover:bg-[#94600F]">
                        <x-icons.icon name="briefcase" />
                        Schedule a Privacy & Compliance Consultation
                    </button>
                </article>
            </div>
        </section>
    </div>
@endsection
