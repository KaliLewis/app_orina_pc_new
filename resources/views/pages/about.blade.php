@extends('layouts.public')

@section('title', 'About Orina Law P.C. | Immigration, Privacy & Compliance Attorneys')

@section(
    'meta_description',
    'Learn about Orina Law P.C., an attorney-led immigration, privacy, and compliance law firm serving individuals, families, professionals, and businesses.'
)

@section('content')
    @php
        $fallbackImage = asset('images/placeholders/legal-placeholder.webp');
    @endphp

    <div class="bg-[#F9FFFF]">
        <section class="bg-white py-20 sm:py-24">
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-[0.95fr_1.05fr] lg:px-8">
                <div>
                    <p class="text-xs font-bold uppercase text-[#B7791F]">
                        About Orina Law P.C.
                    </p>

                    <h1 class="mt-5 font-serif text-4xl font-bold leading-tight text-slate-950 sm:text-5xl">
                        Focused counsel for personal immigration decisions and business compliance obligations.
                    </h1>

                    <p class="mt-6 text-lg leading-8 text-slate-700">
                        Orina Law P.C. serves clients through two clearly separated practice paths: immigration representation for individuals and families, and attorney-led privacy and compliance counsel for businesses.
                    </p>

                    <p class="mt-5 leading-8 text-slate-600">
                        The firm is designed for clients who need practical legal guidance, organized next steps, and a clear understanding of what representation includes before an engagement begins.
                    </p>
                </div>

                <div class="orina-image-frame aspect-[4/3]">
                    <x-public.responsive-image
                        :src="asset('images/home/legal-consultation-placeholder.webp')"
                        alt="Attorney-led consultation for Orina Law P.C. clients"
                        :fallback="$fallbackImage"
                        loading="eager"
                    />
                </div>
            </div>
        </section>

        <section class="py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-6 lg:grid-cols-2">
                    <article class="rounded-lg border border-slate-200 bg-white p-8">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-lg bg-[#0F2486]/10 text-[#0F2486]">
                            <x-icons.icon name="family" />
                        </span>

                        <h2 class="mt-5 font-serif text-2xl font-bold text-slate-950">
                            Immigration representation
                        </h2>

                        <p class="mt-4 leading-8 text-slate-600">
                            Immigration clients receive guidance through family-based matters, adjustment of status, naturalization, humanitarian issues, document planning, agency notices, and practical next steps.
                        </p>
                    </article>

                    <article class="rounded-lg border border-slate-200 bg-white p-8">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-lg bg-[#B7791F]/10 text-[#B7791F]">
                            <x-icons.icon name="briefcase" />
                        </span>

                        <h2 class="mt-5 font-serif text-2xl font-bold text-slate-950">
                            Privacy and compliance counsel
                        </h2>

                        <p class="mt-4 leading-8 text-slate-600">
                            Business clients receive attorney-led support for privacy programs, regulatory compliance, healthcare privacy, AI governance, cybersecurity legal preparedness, technology contracts, training, and executive reporting.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <section class="bg-white py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-[0.8fr_1.2fr]">
                    <div>
                        <p class="text-xs font-bold uppercase text-[#B7791F]">
                            Firm approach
                        </p>

                        <h2 class="mt-4 font-serif text-3xl font-bold text-slate-950">
                            Clear scope before legal work begins.
                        </h2>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach ([
                                'Consultation first, followed by conflict review and scope review.',
                                'Separate content and intake paths for immigration and business matters.',
                                'Legal services governed by licensing rules, professional-responsibility rules, and a signed engagement agreement.',
                                'No attorney-client relationship is created by visiting the website or submitting a general inquiry.',
                            ] as $item)
                            <div class="rounded-lg border border-slate-200 bg-[#F9FFFF] p-5">
                                <div class="flex gap-3">
                                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#B7791F]" aria-hidden="true"></span>
                                    <p class="text-sm leading-7 text-slate-600">{{ $item }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
