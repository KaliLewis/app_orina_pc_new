@extends('layouts.public')

@section('title', 'Immigration Law | Orina Law P.C.')

@section(
    'meta_description',
    'Immigration representation for individuals, families, professionals, and businesses navigating United States immigration processes.'
)

@section('content')
    @php
        $fallbackImage = asset('images/placeholders/legal-placeholder.webp');
    @endphp

    <div class="orina-home bg-[#fbfaf6]">
        <section class="relative overflow-hidden bg-gradient-to-br from-[#fbfaf6] via-white to-[#f3ead6]">
            <div class="absolute right-0 top-0 h-full w-1/3 bg-[#D6A23A]/10" aria-hidden="true"></div>

            <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-4 py-20 sm:px-6 sm:py-24 lg:grid-cols-[1.04fr_0.96fr] lg:px-8 lg:py-28">
                <div>
                    <p class="text-xs font-bold uppercase text-[#B7791F]">
                        Immigration Law
                    </p>

                    <h1 class="mt-5 max-w-4xl font-serif text-4xl font-bold leading-[1.08] text-slate-950 sm:text-5xl lg:text-6xl">
                        A clear immigration path for family, status, and citizenship decisions.
                    </h1>

                    <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-700">
                        Strategic immigration representation for individuals, families, professionals, and businesses navigating the United States immigration system.
                    </p>

                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <button type="button" data-consultation-trigger data-practice="immigration" class="inline-flex items-center justify-center gap-2 rounded-md bg-[#0F2486] px-6 py-4 text-sm font-bold text-white transition hover:bg-[#223389] focus:outline-none focus:ring-2 focus:ring-[#0F2486] focus:ring-offset-2">
                            <x-icons.icon name="family" />
                            Schedule Immigration Consultation
                        </button>

                        <a href="{{ route('resources') }}" class="inline-flex items-center justify-center gap-2 rounded-md border border-[#0F2486]/20 bg-white px-6 py-4 text-sm font-bold text-[#0F2486] transition hover:border-[#0F2486]">
                            <x-icons.icon name="globe" />
                            Read Immigration Resources
                        </a>
                    </div>

                    <p class="mt-7 max-w-2xl text-xs leading-6 text-slate-500">
                        Do not submit confidential, privileged, sensitive, or time-critical information through website forms. Submission does not create an attorney-client relationship.
                    </p>
                </div>

                <div class="relative">
                    <div class="absolute -right-5 -top-5 h-28 w-28 rounded-lg border-[16px] border-[#D6A23A]/35" aria-hidden="true"></div>

                    <div class="orina-image-frame aspect-[4/3] border-[10px] border-white shadow-2xl">
                        <x-public.responsive-image
                            :src="asset('images/home/legal-consultation-placeholder.webp')"
                            alt="Immigration roadmap for family, status, citizenship, and protection matters"
                            :fallback="$fallbackImage"
                            loading="eager"
                        />
                    </div>

                    <div class="relative -mt-10 ml-6 mr-6 rounded-lg border border-slate-200 bg-white p-6 shadow-xl sm:ml-auto sm:mr-8 sm:w-80">
                        <p class="text-xs font-bold uppercase text-[#B7791F]">
                            Client journey
                        </p>

                        <p class="mt-2 font-serif text-xl font-bold text-slate-950">
                            Understand the pathway before you move.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-10 max-w-3xl">
                    <p class="text-xs font-bold uppercase text-[#B7791F]">Process</p>

                    <h2 class="mt-3 font-serif text-3xl font-bold text-slate-950">
                        A practical sequence from first review to next step.
                    </h2>
                </div>

                <div class="grid gap-5 md:grid-cols-4">
                    @foreach ([
                            ['step' => '01', 'title' => 'Assess eligibility', 'text' => 'Review goals, timing, prior immigration history, family facts, employment issues, and practical constraints.'],
                            ['step' => '02', 'title' => 'Build the record', 'text' => 'Identify documents, supporting evidence, forms, declarations, and case-specific risks before filing.'],
                            ['step' => '03', 'title' => 'File with care', 'text' => 'Prepare submissions with attention to accuracy, consistency, deadlines, and procedural requirements.'],
                            ['step' => '04', 'title' => 'Respond clearly', 'text' => 'Support interviews, notices, requests for evidence, follow-up, and decisions about what comes next.'],
                        ] as $item)
                        <article class="orina-card-hover rounded-lg border border-[#D6A23A]/35 bg-white p-6">
                            <p class="text-sm font-bold text-[#B7791F]">{{ $item['step'] }}</p>
                            <h2 class="mt-4 font-serif text-xl font-bold text-slate-950">{{ $item['title'] }}</h2>
                            <p class="mt-3 text-sm leading-7 text-slate-600">{{ $item['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="bg-white py-20 sm:py-24">
            <div class="mx-auto grid max-w-7xl gap-14 px-4 sm:px-6 lg:grid-cols-[0.82fr_1.18fr] lg:px-8">
                <div>
                    <p class="text-xs font-bold uppercase text-[#B7791F]">
                        Services
                    </p>

                    <h2 class="mt-4 font-serif text-3xl font-bold leading-tight text-slate-950 sm:text-4xl">
                        Immigration support organized around life events
                    </h2>

                    <p class="mt-5 leading-8 text-slate-600">
                        The immigration practice assists clients with family-based immigration, adjustment of status, naturalization, humanitarian matters, and related federal immigration proceedings.
                    </p>

                    <p class="mt-4 leading-8 text-slate-600">
                        Each matter is approached with clear intake, careful document review, and practical communication around timing, evidence, and next steps.
                    </p>

                    <div class="orina-image-frame mt-9 aspect-[4/3]">
                        <x-public.responsive-image
                            :src="asset('images/home/legal-documents-placeholder.webp')"
                            alt="Family-based immigration support and client next steps"
                            :fallback="$fallbackImage"
                            loading="eager"
                        />
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach ([
                            ['route' => 'immigration.family', 'icon' => 'family', 'title' => 'Family Immigration', 'text' => 'Family-based petitions, reunification strategy, and related immigration processes for spouses, parents, children, and qualifying relatives.'],
                            ['route' => 'immigration.adjustment', 'icon' => 'globe', 'title' => 'Adjustment of Status', 'text' => 'Guidance for eligible applicants seeking permanent residence from inside the United States.'],
                            ['route' => 'immigration.naturalization', 'icon' => 'scale', 'title' => 'Naturalization', 'text' => 'Preparation and representation through the citizenship process, including eligibility review and interview preparation.'],
                            ['route' => 'immigration.humanitarian', 'icon' => 'shield', 'title' => 'Humanitarian Immigration', 'text' => 'Legal assistance for humanitarian and protection-based matters that require careful fact development.'],
                        ] as $service)
                        <a href="{{ route($service['route']) }}" class="orina-card-hover group rounded-lg border border-slate-200 bg-[#fbfaf6] p-7">
                            <span class="inline-flex h-12 w-12 items-center justify-center rounded-lg bg-[#0F2486]/10 text-[#0F2486]">
                                <x-icons.icon :name="$service['icon']" />
                            </span>

                            <h3 class="mt-5 font-serif text-2xl font-bold text-slate-950">
                                {{ $service['title'] }}
                            </h3>

                            <p class="mt-3 text-sm leading-7 text-slate-600">
                                {{ $service['text'] }}
                            </p>

                            <p class="mt-6 text-sm font-bold text-[#B7791F]">
                                Learn more
                                <span class="inline-block transition-transform group-hover:translate-x-1" aria-hidden="true">→</span>
                            </p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="bg-[#fbfaf6] py-20 sm:py-24">
            <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-[1fr_0.9fr] lg:px-8">
                <div>
                    <p class="text-xs font-bold uppercase text-[#B7791F]">
                        Representation focus
                    </p>

                    <h2 class="mt-4 max-w-3xl font-serif text-3xl font-bold leading-tight text-slate-950 sm:text-4xl">
                        Immigration counsel for clients who need clarity before filing, responding, or planning.
                    </h2>

                    <p class="mt-5 leading-8 text-slate-600">
                        The immigration path is designed for individuals and families who need help understanding eligibility, timing, documentary evidence, and the practical consequences of each step. It also supports professionals and businesses with immigration-related questions tied to employment, family, or status planning.
                    </p>
                </div>

                <div class="grid gap-4">
                    @foreach ([
                            ['title' => 'Initial case review', 'text' => 'Clarify the client goal, immigration history, deadlines, and whether immediate legal action or a deeper review is needed.'],
                            ['title' => 'Document and evidence planning', 'text' => 'Identify required records, supporting documents, translations, declarations, and consistency issues before submission.'],
                            ['title' => 'Federal immigration proceedings', 'text' => 'Support related federal immigration matters through careful preparation, communication, and follow-up.'],
                            ['title' => 'Consultation boundaries', 'text' => 'The consultation helps identify next steps, but representation begins only after conflict review, scope approval, and a signed engagement agreement.'],
                        ] as $item)
                        <article class="rounded-lg border border-slate-200 bg-white p-6">
                            <h3 class="font-serif text-xl font-bold text-slate-950">{{ $item['title'] }}</h3>
                            <p class="mt-3 text-sm leading-7 text-slate-600">{{ $item['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="bg-[#0F2486] py-16 text-white">
            <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
                <div>
                    <p class="text-xs font-bold uppercase text-[#D6A23A]">Start with the right consultation</p>
                    <h2 class="mt-3 max-w-3xl font-serif text-3xl font-bold leading-tight">Bring the immigration question, timeline, and documents you already have.</h2>
                    <p class="mt-4 max-w-3xl text-sm leading-7 text-blue-100">
                        The consultation helps identify the relevant pathway, the information needed for review, and the practical next step for the matter.
                    </p>
                </div>

                <button type="button" data-consultation-trigger data-practice="immigration" class="inline-flex items-center justify-center gap-2 rounded-md bg-white px-6 py-4 text-sm font-bold text-[#0F2486]">
                    <x-icons.icon name="family" />
                    Immigration Consultation
                </button>
            </div>
        </section>
    </div>
@endsection
