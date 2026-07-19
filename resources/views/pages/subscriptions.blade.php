@extends('layouts.public')

@section('title', 'Privacy & Compliance Subscription Plans | Orina Law P.C.')

@section(
    'meta_description',
    'Privacy and compliance subscription plans for businesses that need attorney-led legal guidance, compliance support, contracts, training, AI governance, and executive reporting.'
)

@section('content')
    <div class="orina-home bg-[#F9FFFF]">
        <section class="bg-gradient-to-br from-[#F9FFFF] via-white to-[#f3ead6] py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="max-w-4xl">
                    <p class="text-xs font-bold uppercase text-[#B7791F]">
                        Privacy & Compliance Subscription Plans
                    </p>

                    <h1 class="mt-5 font-serif text-4xl font-bold leading-tight text-slate-950 sm:text-5xl">
                        An assigned attorney-led privacy and compliance department for a predictable monthly fee.
                    </h1>

                    <p class="mt-6 max-w-3xl text-lg leading-8 text-slate-700">
                        Instead of hiring a full-time privacy attorney, compliance officer, and support team, businesses can subscribe to Orina Law P.C. for recurring legal leadership, defined deliverables, and coordinated support.
                    </p>

                    <p class="mt-5 max-w-3xl rounded-lg border border-[#D6A23A]/35 bg-white/80 p-5 text-sm leading-7 text-slate-600">
                        Plans are not direct online purchases. Every prospective client must complete a consultation, conflict review, scope review, and engagement approval before representation begins.
                    </p>
                </div>
            </div>
        </section>

        <section class="py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid items-start gap-6 lg:grid-cols-2">
                    @foreach ([
                            [
                                'name' => 'Essential',
                                'price' => '$2,000 per month',
                                'description' => 'For startups and smaller organizations that need dependable ongoing privacy and compliance guidance.',
                                'popular' => false,
                                'items' => [
                                    'Assigned Privacy & Compliance Attorney',
                                    'Compliance professional support',
                                    'Dedicated Account Manager',
                                    'Monthly strategy meeting',
                                    'Ongoing privacy and compliance guidance',
                                    'Core policy maintenance',
                                    'Contract and data-term review within the plan scope',
                                    'Regulatory updates',
                                    'Annual compliance health review',
                                    'Secure client communication portal',
                                ],
                            ],
                            [
                                'name' => 'Professional',
                                'price' => '$5,000 per month',
                                'description' => 'For growing businesses that want a complete outsourced privacy and compliance department.',
                                'popular' => true,
                                'items' => [
                                    'Lead Privacy & Compliance Attorney',
                                    'Associate attorney support',
                                    'Privacy and compliance professionals',
                                    'Dedicated Account Manager',
                                    'Weekly strategy meetings',
                                    'Priority response',
                                    'Ongoing privacy and compliance advice',
                                    'Privacy and compliance roadmap',
                                    'Policy drafting and implementation support',
                                    'Vendor contract and data processing agreement review',
                                    'Privacy impact assessments',
                                    'AI governance guidance',
                                    'Employee training',
                                    'Quarterly executive compliance reports',
                                    'Annual comprehensive compliance assessment',
                                    'Incident-response plan maintenance',
                                    'Annual tabletop exercise',
                                ],
                            ],
                            [
                                'name' => 'Executive',
                                'price' => '$10,000 per month',
                                'description' => 'For organizations requiring executive-level privacy and compliance leadership and broader program management.',
                                'popular' => false,
                                'items' => [
                                    'Senior Privacy & Compliance Attorney',
                                    'Expanded legal and compliance team',
                                    'Weekly executive meetings',
                                    'Priority leadership access',
                                    'Board and executive advisory support',
                                    'Multi-state and cross-border privacy guidance',
                                    'Compliance program management',
                                    'Regulatory-readiness assessments',
                                    'Internal-investigation support',
                                    'Advanced AI and data-governance assistance',
                                    'Incident-response leadership',
                                    'Customized executive and employee training',
                                ],
                            ],
                            [
                                'name' => 'Enterprise',
                                'price' => 'Tailored pricing',
                                'description' => 'For larger, regulated, multi-entity, high-growth, or international organizations requiring customized support.',
                                'popular' => false,
                                'items' => [
                                    'Dedicated or embedded personnel',
                                    'Multiple business units or locations',
                                    'Customized service levels',
                                    'Expanded incident-response support',
                                    'On-site assessments and training',
                                    'Industry-specific compliance programs',
                                    'Customized dashboards and reporting',
                                    'Coordination with local counsel, auditors, cybersecurity professionals, and other advisers',
                                ],
                            ],
                        ] as $plan)
                        <article class="orina-card-hover relative rounded-lg border {{ $plan['popular'] ? 'border-[#B7791F] bg-white shadow-soft' : 'border-slate-200 bg-white' }} p-6">
                            @if ($plan['popular'])
                                <p class="mb-4 inline-flex rounded-md bg-[#B7791F] px-3 py-1 text-xs font-bold uppercase text-white">
                                    Most Popular
                                </p>
                            @endif

                            <h2 class="font-serif text-2xl font-bold text-slate-950">{{ $plan['name'] }}</h2>
                            <p class="mt-3 text-lg font-bold text-[#0F2486]">{{ $plan['price'] }}</p>
                            <p class="mt-4 text-sm leading-7 text-slate-600">{{ $plan['description'] }}</p>

                            <ul class="mt-6 space-y-3 text-sm leading-6 text-slate-600">
                                @foreach ($plan['items'] as $item)
                                    <li class="flex gap-3">
                                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#B7791F]" aria-hidden="true"></span>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </article>
                    @endforeach
                </div>

                <div class="mt-12 flex justify-center">
                    <button type="button" data-consultation-trigger data-practice="privacy" class="inline-flex items-center justify-center gap-2 rounded-md bg-[#0F2486] px-6 py-4 text-sm font-bold text-white transition hover:bg-[#223389]">
                        <x-icons.icon name="briefcase" />
                        Schedule a Privacy & Compliance Consultation
                    </button>
                </div>
            </div>
        </section>
    </div>
@endsection
