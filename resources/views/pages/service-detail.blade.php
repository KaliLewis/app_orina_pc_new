@extends('layouts.public')

@section('title', $title . ' | Orina Law P.C.')

@section('meta_description', $description)

@section('content')
    @php
        $practiceColor = $practice === 'Privacy & Compliance Law' ? '#B7791F' : '#0F2486';
        $isBusiness = $practice === 'Privacy & Compliance Law';
        $backRoute = $isBusiness ? route('privacy-compliance.index') : route('immigration.index');
        $backLabel = $isBusiness ? 'Privacy & Compliance' : 'Immigration';
        $drawerPractice = $isBusiness ? 'privacy' : 'immigration';
        $drawerLabel = $isBusiness ? 'Schedule a Privacy & Compliance Consultation' : 'Schedule Immigration Consultation';
        $drawerIcon = $isBusiness ? 'briefcase' : 'family';
        $image = $isBusiness ? 'images/home/governance-file-placeholder.webp' : 'images/home/legal-documents-placeholder.webp';
    @endphp

    <div class="orina-home bg-[#F9FFFF]">
        <section class="bg-white py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-12 lg:grid-cols-[0.95fr_1.05fr] lg:items-center">
                    <div>
                        <p class="text-xs font-bold uppercase" style="color: {{ $practiceColor }}">
                            {{ $practice }}
                        </p>

                        <h1 class="mt-5 max-w-4xl font-serif text-4xl font-bold leading-tight text-slate-950 sm:text-5xl">
                            {{ $title }}
                        </h1>

                        <p class="mt-6 max-w-3xl text-lg leading-8 text-slate-700">
                            {{ $description }}
                        </p>

                        <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                            <button type="button" data-consultation-trigger data-practice="{{ $drawerPractice }}" class="inline-flex items-center justify-center gap-2 rounded-md px-6 py-4 text-sm font-bold text-white transition {{ $isBusiness ? 'bg-[#B7791F] hover:bg-[#94600F]' : 'bg-[#0F2486] hover:bg-[#223389]' }}">
                                <x-icons.icon :name="$drawerIcon" />
                                {{ $drawerLabel }}
                            </button>

                            <a href="{{ $backRoute }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-6 py-4 text-sm font-bold text-[#0F2486] transition hover:border-[#0F2486] hover:bg-blue-50">
                                Back to {{ $backLabel }}
                            </a>
                        </div>
                    </div>

                    <div class="rounded-lg border border-slate-200 bg-[#F9FFFF] p-4 shadow-xl">
                        <div class="orina-image-frame aspect-[4/3]">
                            <x-public.responsive-image
                                :src="asset($image)"
                                :alt="$title . ' legal service placeholder image'"
                                :fallback="asset('images/placeholders/legal-placeholder.webp')"
                                loading="eager"
                            />
                        </div>

                        <div class="mt-5 flex items-start gap-4 rounded-lg bg-white p-5">
                            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-lg {{ $isBusiness ? 'bg-[#B7791F]/10 text-[#B7791F]' : 'bg-[#0F2486]/10 text-[#0F2486]' }}">
                                <x-icons.icon name="scale" />
                            </span>

                            <p class="text-sm leading-7 text-slate-600">
                                Every matter begins with intake, conflict review, scope review, and written engagement approval before representation begins.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-[0.78fr_1.22fr]">
                    <div>
                        <p class="text-xs font-bold uppercase" style="color: {{ $practiceColor }}">
                            Service details
                        </p>

                        <h2 class="mt-4 font-serif text-3xl font-bold leading-tight text-slate-950">
                            What this service can include
                        </h2>

                        <p class="mt-5 leading-8 text-slate-600">
                            This page summarizes common workstreams for the service area. The exact legal work, timeline, communications, and deliverables depend on the client facts and the approved engagement scope.
                        </p>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach ($items as $item)
                            <article class="orina-card-hover rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                                <div class="flex items-start gap-4">
                                    <span class="mt-0.5 inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full {{ $isBusiness ? 'bg-[#B7791F]/10 text-[#B7791F]' : 'bg-[#0F2486]/10 text-[#0F2486]' }}" aria-hidden="true">
                                        <x-icons.icon name="shield" class="h-4 w-4" />
                                    </span>

                                    <p class="text-sm font-semibold leading-7 text-slate-700">{{ $item }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white py-16">
            <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
                @foreach ([
                        ['title' => '1. Consultation', 'text' => 'The initial conversation helps identify the legal issue, the relevant facts, and the documents or decisions that may affect next steps.'],
                        ['title' => '2. Scope review', 'text' => 'The firm reviews conflicts, licensing considerations, professional-responsibility rules, client facts, and the appropriate engagement scope.'],
                        ['title' => '3. Representation', 'text' => 'Legal work begins only after the firm approves the matter and the client signs the applicable engagement agreement.'],
                    ] as $step)
                    <article class="rounded-lg border border-slate-200 bg-[#F9FFFF] p-6">
                        <h3 class="font-serif text-xl font-bold text-slate-950">
                            {{ $step['title'] }}
                        </h3>

                        <p class="mt-4 text-sm leading-7 text-slate-600">
                            {{ $step['text'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-lg border border-slate-200 bg-white p-6 sm:p-8">
                    <p class="text-sm leading-7 text-slate-600">
                        The scope of any engagement depends on conflict review, attorney licensing requirements, applicable professional-responsibility rules, the governing law, client facts, and the signed engagement agreement.
                    </p>
                </div>
            </div>
        </section>

        @isset($note)
            <section class="bg-[#0F2486] py-14 text-white">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <p class="max-w-4xl text-sm leading-7 text-blue-100">{{ $note }}</p>
                </div>
            </section>
        @endisset
    </div>
@endsection
