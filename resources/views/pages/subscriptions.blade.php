@extends('layouts.public')

@section('title', 'Privacy, Compliance & Audit Subscription Plans | Orina Law P.C.')

@section(
    'meta_description',
    'Privacy and compliance subscription plans for businesses that need attorney-led legal guidance, compliance support, contracts, training, AI governance, and executive reporting.'
)

@section('content')
    <div class="orina-home bg-[#F9FFFF]">
        <section class="bg-gradient-to-br from-[#F9FFFF] via-white to-[#f3ead6] py-20 sm:py-24">
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-[1.02fr_0.98fr] lg:px-8">
                <div>
                    <p class="text-xs font-bold uppercase text-[#B7791F]">
                        Privacy, Compliance & Audit Subscription Plans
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

                <div class="relative">
                    <div class="absolute -right-4 -top-4 h-24 w-24 rounded-lg border-[14px] border-[#D6A23A]/30" aria-hidden="true"></div>
                    <div class="relative overflow-hidden rounded-xl border-[10px] border-white bg-white shadow-2xl">
                        <div class="orina-image-frame aspect-[16/10]">
                            <x-public.responsive-image :src="config('site-images.consultation')" alt="Attorney-led privacy and compliance strategy meeting" :fallback="config('site-images.professional_workspace')" loading="eager" />
                        </div>
                        <div class="bg-[#0F2486] p-6 text-white">
                            <p class="text-xs font-bold uppercase tracking-wide text-[#D6A23A]">A coordinated legal department</p>
                            <h2 class="mt-2 font-serif text-2xl font-bold">Legal leadership with a defined operating rhythm.</h2>
                            <div class="mt-5 grid gap-3 text-sm text-blue-100 sm:grid-cols-2">
                                @foreach (['Assigned legal team', 'Predictable monthly scope', 'Recurring strategy meetings', 'Executive-ready reporting'] as $benefit)
                                    <p class="flex gap-2"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#D6A23A]"></span>{{ $benefit }}</p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-12 max-w-3xl">
                    <p class="text-xs font-bold uppercase text-[#B7791F]">Choose the appropriate service level</p>
                    <h2 class="mt-3 font-serif text-3xl font-bold leading-tight text-slate-950 sm:text-4xl">Plans built around responsibility, access, and deliverables.</h2>
                    <p class="mt-5 leading-8 text-slate-600">Every plan begins with a consultation and scope review so the proposed team and deliverables match the organization’s actual legal and compliance needs.</p>
                </div>
                <div class="grid items-start gap-5 md:grid-cols-2 xl:grid-cols-4">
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
                        <article
                            x-data="{ expanded: false }"
                            class="orina-card-hover relative flex flex-col rounded-xl border bg-white p-6 {{ $plan['popular'] ? 'border-[#B7791F] shadow-[0_20px_50px_rgba(183,121,31,0.16)]' : 'border-slate-200' }}"
                        >
                            <span class="absolute inset-x-0 top-0 h-1.5 {{ $plan['popular'] ? 'bg-[#B7791F]' : 'bg-[#0F2486]' }}" aria-hidden="true"></span>

                            @if ($plan['popular'])
                                <p class="mb-4 inline-flex w-fit rounded-full bg-[#B7791F]/10 px-3 py-1 text-[0.68rem] font-bold uppercase tracking-wide text-[#94600F]">
                                    Most Popular
                                </p>
                            @else
                                <p class="mb-4 inline-flex w-fit rounded-full bg-[#0F2486]/8 px-3 py-1 text-[0.68rem] font-bold uppercase tracking-wide text-[#0F2486]">
                                    Privacy, Compliance & Audit
                                </p>
                            @endif

                            <div class="min-h-[12rem] border-b border-slate-100 pb-6">
                                <h2 class="font-serif text-2xl font-bold text-slate-950">{{ $plan['name'] }}</h2>
                                <p class="mt-3 text-lg font-bold text-[#0F2486]">{{ $plan['price'] }}</p>
                                <p class="mt-4 text-sm leading-6 text-slate-600">{{ $plan['description'] }}</p>
                            </div>

                            <p class="mt-6 text-xs font-bold uppercase tracking-[0.14em] text-[#B7791F]">Plan includes</p>
                            <ul class="mt-4 space-y-3 text-sm leading-6 text-slate-600">
                                @foreach ($plan['items'] as $item)
                                    <li
                                        @if ($loop->iteration > 6) x-cloak x-show="expanded" x-transition.opacity @endif
                                        class="flex gap-3"
                                    >
                                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#B7791F]" aria-hidden="true"></span>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            @if (count($plan['items']) > 6)
                                <button
                                    type="button"
                                    @click="expanded = !expanded"
                                    class="mt-5 inline-flex w-fit items-center gap-2 text-xs font-bold uppercase tracking-wide text-[#0F2486] hover:text-[#B7791F]"
                                    :aria-expanded="expanded"
                                >
                                    <span x-text="expanded ? 'Show fewer features' : 'Show {{ count($plan['items']) - 6 }} more features'"></span>
                                    <span class="transition-transform" :class="expanded ? 'rotate-180' : ''" aria-hidden="true">↓</span>
                                </button>
                            @endif

                        </article>
                    @endforeach
                </div>

                <div class="mt-12 flex justify-center">
                    <button type="button" data-consultation-trigger data-practice="privacy" class="inline-flex items-center justify-center gap-2 rounded-md bg-[#0F2486] px-6 py-4 text-sm font-bold text-white transition hover:bg-[#223389]">
                        <x-icons.icon name="briefcase" />
                        Schedule a Privacy, Compliance & Audit Consultation
                    </button>
                </div>
            </div>
        </section>
    </div>
@endsection
