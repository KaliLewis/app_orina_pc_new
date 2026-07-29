@extends('layouts.public')

@section('title', 'About Orina Law P.C.')

@section(
    'meta_description',
    'Learn about Orina Law P.C. and its focused, attorney-led legal services.'
)

@section('content')
    @php
        $fallbackImage = config('site-images.professional_workspace');
    @endphp

    <div class="orina-home bg-[#F9FFFF]">
        <section class="relative overflow-hidden bg-gradient-to-br from-white via-[#F9FFFF] to-[#EEF3FF] py-20 sm:py-24">
            <div class="pointer-events-none absolute -left-24 -top-24 h-72 w-72 rounded-full bg-[#D6A23A]/10 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-24 right-1/4 h-80 w-80 rounded-full bg-[#0F2486]/10 blur-3xl" aria-hidden="true"></div>

            <div class="relative mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-[0.95fr_1.05fr] lg:items-stretch lg:px-8">
                <div class="order-2 flex max-w-3xl flex-col justify-center py-2 lg:order-1 lg:min-h-full lg:py-8">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="h-px w-10 bg-[#B7791F]" aria-hidden="true"></span>
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#B7791F]">
                                About Orina Law P.C.
                            </p>
                        </div>

                        <h1 class="mt-7 font-serif text-4xl font-bold leading-tight text-slate-950 sm:text-5xl">
                            Focused counsel across privacy, compliance, and immigration law.
                        </h1>
                    </div>

                    <p class="mt-9 border-l-4 border-[#B7791F] pl-5 text-lg leading-8 text-slate-700">
                        Orina Law P.C. provides attorney-led privacy, compliance, and audit counsel to businesses and organizations, together with immigration representation for individuals and families. The firm approaches each matter with a practical legal strategy shaped around the client’s goals, responsibilities, and operating circumstances.
                    </p>

                    <div class="mt-9 space-y-8">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#0F2486]">Focused guidance</p>
                            <p class="mt-3 max-w-2xl leading-8 text-slate-600">
                                Business clients receive guidance connecting legal requirements to policies, contracts, governance, and daily operations. Immigration clients receive support with pathways, records, and agency requirements.
                            </p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#0F2486]">Clear engagement</p>
                            <p class="mt-3 max-w-2xl leading-8 text-slate-600">
                                Matters receive attorney oversight, clear communication, and organized next steps, with needs, conflicts, requirements, deliverables, and engagement terms reviewed before work begins.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="relative order-1 mx-auto flex h-full w-full max-w-2xl items-center lg:order-2">
                    <div class="pointer-events-none absolute -inset-4 rotate-2 rounded-3xl border border-[#0F2486]/10 bg-white/50" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -right-5 -top-5 h-24 w-24 rounded-full border border-[#D6A23A]/35" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -bottom-6 -left-6 h-32 w-32 rounded-full bg-[#D6A23A]/15 blur-2xl" aria-hidden="true"></div>

                    <div class="relative w-full overflow-hidden rounded-2xl border border-white/20 bg-[#0F2486] p-5 shadow-[0_30px_80px_rgba(15,36,134,0.28)] sm:p-7">
                        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-transparent via-[#D6A23A] to-transparent" aria-hidden="true"></div>
                        <div class="relative overflow-hidden rounded-xl border border-white/15 bg-[#12298D]">
                            <img
                                src="{{ asset('images/brand/orina_law_logo.jpg') }}"
                                alt="Orina Law P.C."
                                class="aspect-square h-full w-full object-cover"
                                loading="eager"
                                fetchpriority="high"
                                decoding="async"
                            >
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#07144F]/20 via-transparent to-white/5" aria-hidden="true"></div>
                        </div>

                        <div class="flex flex-col gap-3 px-1 pb-1 pt-6 text-white sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#D6A23A]">Orina Law P.C.</p>
                                <p class="mt-2 text-sm leading-6 text-blue-100">Practical counsel. Clear direction.</p>
                            </div>
                            <span class="w-fit border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-white">
                                Boston, Massachusetts
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="relative overflow-hidden bg-white py-20 sm:py-24">
            <div class="pointer-events-none absolute -right-24 top-8 h-72 w-72 rounded-full bg-[#0F2486]/10 blur-3xl" aria-hidden="true"></div>
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto mb-12 max-w-3xl text-center">
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#B7791F]">How we help</p>
                    <h2 class="mt-4 font-serif text-3xl font-bold text-slate-950 sm:text-4xl">Two focused paths. One standard of careful counsel.</h2>
                    <p class="mt-5 leading-8 text-slate-600">Legal support is organized around the distinct needs of organizations, individuals, and families.</p>
                </div>

                <div class="grid gap-7 lg:grid-cols-2">
                    @foreach ([
                        [
                            'eyebrow' => 'Businesses and organizations',
                            'title' => 'Privacy and compliance counsel',
                            'text' => 'Privacy and compliance counsel helps organizations understand their legal obligations and translate them into practical policies, contracts, governance processes, and day-to-day controls. Orina Law P.C. provides attorney-led support for privacy program development, regulatory compliance, healthcare privacy, AI governance, cybersecurity legal preparedness, technology contracts, workforce training, and executive reporting. Services may address a defined project or provide ongoing legal leadership, with priorities and deliverables shaped around the organization’s operations, information practices, risk profile, and approved engagement scope.',
                            'image' => config('site-images.privacy_compliance'),
                            'alt' => 'Attorney-led privacy and compliance counsel for businesses',
                        ],
                        [
                            'eyebrow' => 'Individuals and families',
                            'title' => 'Immigration representation',
                            'text' => 'Immigration representation helps individuals and families understand available legal pathways and navigate the records, filings, deadlines, and agency requirements involved in a matter. Orina Law P.C. provides guidance in family-based immigration, adjustment of status, naturalization, humanitarian matters, document planning, and responses to agency notices. The firm reviews the client’s goals and circumstances, explains practical next steps, and provides organized attorney-led support within the agreed scope of representation.',
                            'image' => config('site-images.immigration'),
                            'alt' => 'Immigration representation for individuals and families',
                        ],
                    ] as $practice)
                        <article class="orina-card-hover relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_18px_50px_rgba(15,36,134,0.09)]">
                            <div class="orina-image-frame relative aspect-[16/9] rounded-none">
                                <x-public.responsive-image :src="$practice['image']" :alt="$practice['alt']" :fallback="$fallbackImage" loading="lazy" />
                                <div class="absolute inset-0 bg-gradient-to-t from-[#07144F]/55 via-transparent to-transparent" aria-hidden="true"></div>
                            </div>
                            <div class="relative p-8 sm:p-10">
                                <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#0F2486] via-[#D6A23A] to-[#0F2486]" aria-hidden="true"></span>
                                <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#B7791F]">{{ $practice['eyebrow'] }}</p>
                                <h2 class="mt-3 font-serif text-3xl font-bold text-slate-950">{{ $practice['title'] }}</h2>
                                <p class="mt-5 leading-8 text-slate-600">{{ $practice['text'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="relative overflow-hidden bg-gradient-to-br from-[#07144F] via-[#0F2486] to-[#223389] py-20 text-white sm:py-24">
            <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-[#D6A23A]/15 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -left-32 bottom-0 h-80 w-80 rounded-full border border-white/10" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-12 max-w-3xl">
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#D6A23A]">Meet the team</p>
                    <h2 class="mt-4 font-serif text-3xl font-bold sm:text-4xl">Experienced leadership across both practice areas.</h2>
                </div>

                <article class="overflow-hidden rounded-2xl border border-white/20 bg-white text-slate-900 shadow-[0_30px_90px_rgba(3,10,45,0.40)]">
                    <div class="grid items-start lg:grid-cols-[0.8fr_1.2fr]">
                        <div class="bg-gradient-to-br from-[#EEF3FF] to-white p-6 sm:p-8 lg:p-10">
                            <div class="orina-image-frame mx-auto aspect-[4/5] w-full max-w-md overflow-hidden rounded-xl border-4 border-white bg-slate-100 shadow-[0_20px_50px_rgba(15,36,134,0.18)]">
                                <x-public.responsive-image
                                    :src="asset('images/people/jephnei-orina.jpeg')"
                                    alt="Dr. Jephnei Orina, Founder and Managing Attorney"
                                    :fallback="$fallbackImage"
                                    loading="lazy"
                                    class="object-cover object-top"
                                />
                            </div>
                        </div>

                        <div class="p-8 sm:p-10 lg:py-12 lg:pl-4 lg:pr-14">
                            <p class="text-xs font-bold uppercase tracking-wide text-[#B7791F]">Founder and Managing Attorney</p>
                            <h3 class="mt-3 font-serif text-3xl font-bold text-slate-950 sm:text-4xl">Dr. Jephnei Orina</h3>
                            <div class="mt-6 space-y-4 leading-8 text-slate-600">
                                <p>Dr. Orina is a qualified litigation attorney admitted in both the Commonwealth of Massachusetts, United States, and the Republic of Kenya. His courtroom and advisory experience includes civil disputes, U.S. immigration matters, personal injury, business litigation, and family law.</p>
                                <p>He has handled motor vehicle accident claims, employment disputes, high-conflict child custody and divorce cases, and partnership conflicts, bringing strategic clarity, persuasive advocacy, and tenacity to client matters.</p>
                                <p>He also advises United States–East Africa startups and small-to-medium enterprises on corporate structuring, contract disputes, and governance, with research interests in artificial intelligence and digital rights.</p>
                                <p>Dr. Orina completed his Doctor of Juridical Science (S.J.D.) at Suffolk University Law School in Boston, Massachusetts, with a focus on artificial intelligence and child privacy.</p>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-slate-200 bg-[#F9FFFF] p-7 sm:p-9 lg:p-10">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-[#B7791F]">Education</p>
                            <div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                                @foreach ([
                                    ['degree' => 'S.J.D.', 'school' => 'Suffolk University Law School', 'logo' => 'suffolk_university.jpeg'],
                                    ['degree' => 'LL.M.', 'school' => 'Northeastern University School of Law', 'logo' => 'northeastern_university.png'],
                                    ['degree' => 'Postgraduate Diploma in Law', 'school' => 'Kenya School of Law', 'logo' => 'kenya_school_of_law.png'],
                                    ['degree' => 'M.B.A.', 'school' => 'Kisii University', 'logo' => 'kisii_university.jpeg'],
                                    ['degree' => 'LL.B.', 'school' => 'University of Nairobi', 'logo' => 'uon_logo.jpeg'],
                                    ['degree' => 'B.A.', 'school' => 'Kisii University', 'logo' => 'kisii_university.jpeg'],
                                ] as $education)
                                    <div class="flex items-center gap-4 rounded-lg border border-slate-200 bg-white p-4 shadow-[0_6px_18px_rgba(15,23,42,0.04)] transition hover:border-[#B7791F]/45 hover:shadow-[0_10px_24px_rgba(15,36,134,0.08)]">
                                        <span class="inline-flex h-20 w-20 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white p-2 shadow-sm">
                                            <img
                                                src="{{ asset('images/institutions/' . $education['logo']) }}"
                                                alt="{{ $education['school'] }} logo"
                                                width="172"
                                                height="148"
                                                class="block max-h-full max-w-full object-contain"
                                                loading="lazy"
                                            >
                                        </span>
                                        <div>
                                            <p class="font-bold text-[#0F2486]">{{ $education['degree'] }}</p>
                                            <p class="mt-1 text-sm leading-6 text-slate-600">{{ $education['school'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-8 border-t border-slate-200 pt-8">
                            <p class="text-xs font-bold uppercase tracking-wide text-[#B7791F]">Professional memberships</p>
                            <div class="mt-5 grid gap-3 sm:grid-cols-3">
                                @foreach ([
                                    ['name' => 'Massachusetts Bar Association', 'logo' => 'massachusets_bar_association.png'],
                                    ['name' => 'Boston Bar Association', 'logo' => 'boston_bar_association.jpeg'],
                                    ['name' => 'Law Society of Kenya', 'logo' => 'lsk_logo.png'],
                                ] as $membership)
                                    <div class="flex items-center gap-4 rounded-lg border border-[#0F2486]/15 bg-white px-4 py-4 text-sm font-semibold text-slate-700 shadow-[0_6px_18px_rgba(15,23,42,0.04)] transition hover:border-[#B7791F]/45">
                                        <span class="inline-flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-slate-200 bg-white p-1.5 shadow-sm">
                                            <img
                                                src="{{ asset('images/institutions/' . $membership['logo']) }}"
                                                alt="{{ $membership['name'] }} logo"
                                                class="h-full w-full object-contain"
                                                loading="lazy"
                                            >
                                        </span>
                                        <p>{{ $membership['name'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <section class="relative overflow-hidden bg-gradient-to-br from-white via-[#F9FFFF] to-[#EEF3FF] py-20 sm:py-24">
            <div class="pointer-events-none absolute -left-32 bottom-0 h-80 w-80 rounded-full bg-[#D6A23A]/10 blur-3xl" aria-hidden="true"></div>
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-[0_24px_70px_rgba(15,36,134,0.10)] lg:grid-cols-[0.82fr_1.18fr] lg:items-stretch">
                    <div class="orina-image-frame relative min-h-[32rem] rounded-none lg:h-full lg:min-h-full">
                            <x-public.responsive-image
                                :src="config('site-images.consultation')"
                                alt="Attorney consultation and engagement scope review"
                                :fallback="$fallbackImage"
                                loading="lazy"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-[#07144F]/95 via-[#07144F]/35 to-[#07144F]/10" aria-hidden="true"></div>
                            <div class="absolute inset-x-0 bottom-0 p-7 text-white sm:p-10 lg:p-12">
                                <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#D6A23A]">Firm approach</p>
                                <h2 class="mt-4 max-w-xl font-serif text-3xl font-bold text-white">
                                    Clear scope before legal work begins.
                                </h2>
                                <p class="mt-4 text-sm font-semibold leading-7 text-blue-100">Attorney consultation and engagement scope review</p>
                                <div class="mt-6 border-l-4 border-[#D6A23A] pl-4">
                                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#D6A23A]">How representation begins</p>
                                    <p class="mt-2 max-w-xl text-sm font-semibold leading-7 text-white">
                                        A deliberate intake and review process helps the firm understand the legal need, identify the appropriate scope, and set clear expectations before representation begins.
                                    </p>
                                </div>
                            </div>
                    </div>

                    <div class="grid gap-px bg-slate-200 sm:grid-cols-2">
                        @foreach ([
                                ['label' => 'Initial consultation', 'text' => 'Consultation first, followed by conflict review and scope review.'],
                                ['label' => 'Focused intake', 'text' => 'A focused content and intake path for your selected legal needs.'],
                                ['label' => 'Formal engagement', 'text' => 'Legal services governed by licensing rules, professional-responsibility rules, and a signed engagement agreement.'],
                                ['label' => 'Important boundary', 'text' => 'No attorney-client relationship is created by visiting the website or submitting a general inquiry.'],
                            ] as $item)
                            <article class="group relative min-h-44 overflow-hidden bg-[#F9FFFF] p-6 transition hover:bg-white sm:p-8">
                                <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#0F2486] to-[#D6A23A]" aria-hidden="true"></span>
                                <div class="flex items-start gap-4">
                                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#B7791F]/10 font-serif text-sm font-bold text-[#B7791F]">
                                        {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-wide text-[#0F2486]">{{ $item['label'] }}</p>
                                        <p class="mt-3 text-sm leading-7 text-slate-600">{{ $item['text'] }}</p>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
