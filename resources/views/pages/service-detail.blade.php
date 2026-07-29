@extends('layouts.public')

@section('title', $title . ' | Orina Law P.C.')

@section('meta_description', $description)

@section('content')
    @php
        $serviceRecord = \Illuminate\Support\Facades\Schema::hasTable('legal_services')
            ? \App\Models\LegalService::query()
                ->where('route_name', request()->route()?->getName())
                ->first()
            : null;
        $managedService = $serviceRecord?->is_published ? $serviceRecord : null;
        if ($managedService) {
            $title = $managedService->title;
            $definition = $managedService->definition ?: $definition;
            $description = $managedService->description ?: $description;
            $items = filled($managedService->items) ? $managedService->items : $items;
            $note = $managedService->notice ?: ($note ?? null);
        }
        $practiceColor = $practice === 'Privacy & Compliance Law' ? '#B7791F' : '#0F2486';
        $isBusiness = $practice === 'Privacy & Compliance Law';
        $backRoute = $isBusiness ? route('privacy-compliance.index') : route('immigration.index');
        $backLabel = $isBusiness ? 'Privacy & Compliance' : 'Immigration';
        $drawerPractice = $isBusiness ? 'privacy' : 'immigration';
        $drawerLabel = $isBusiness ? 'Schedule a Privacy & Compliance Consultation' : 'Schedule Immigration Consultation';
        $drawerIcon = $isBusiness ? 'briefcase' : 'family';
        $serviceImages = config('service-images.' . $title, []);
        $primaryImage = $serviceImages['primary']
            ?? ($isBusiness ? config('site-images.professional_workspace') : config('site-images.legal_documents'));
        $secondaryImage = $serviceImages['secondary'] ?? $primaryImage;
        if ($serviceRecord) {
            $primaryImage = $serviceRecord->imageUrl('primary_image_path') ?: $primaryImage;
            $secondaryImage = $serviceRecord->imageUrl('secondary_image_path') ?: $secondaryImage;
        }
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

                        <div class="mt-6 max-w-3xl border-l-4 pl-5 {{ $isBusiness ? 'border-[#B7791F]' : 'border-[#0F2486]' }}">
                            <p class="text-xs font-bold uppercase tracking-[0.14em]" style="color: {{ $practiceColor }}">What this service is</p>
                            <p class="mt-2 text-lg font-semibold leading-8 text-slate-800">{{ $definition }}</p>
                        </div>

                        <p class="mt-5 max-w-3xl leading-8 text-slate-600">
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

                        <div class="mt-7 max-w-3xl rounded-lg border border-[#D6A23A]/50 bg-[#fffaf0] p-5" role="note" aria-label="Legal service notice">
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#B7791F]/10 text-[#94600F]">
                                    <x-icons.icon name="scale" class="h-4 w-4" />
                                </span>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#94600F]">Legal service notice</p>
                                    <p class="mt-2 text-sm leading-7 text-slate-700">
                                        {{ $note ?? 'This page provides general information, not legal advice. Services depend on the client’s facts, conflict review, attorney licensing requirements, applicable professional-responsibility rules, and a signed engagement agreement.' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-[#F9FFFF] shadow-[0_24px_60px_rgba(15,36,134,0.16)]">
                        <div class="orina-image-frame relative aspect-[4/3]">
                            <x-public.responsive-image
                                :src="$primaryImage"
                                :alt="$title . ' legal service setting'"
                                :fallback="config('site-images.professional_workspace')"
                                loading="eager"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-[#07144F]/90 via-[#07144F]/15 to-transparent" aria-hidden="true"></div>
                            <div class="absolute inset-x-0 bottom-0 p-6 text-white sm:p-8">
                                <div class="border-l-4 {{ $isBusiness ? 'border-[#D6A23A]' : 'border-white/70' }} pl-4">
                                    <p class="text-xs font-bold uppercase tracking-[0.14em] {{ $isBusiness ? 'text-[#D6A23A]' : 'text-blue-100' }}">
                                        Before representation
                                    </p>
                                    <p class="mt-2 max-w-xl text-sm font-semibold leading-7 text-white">
                                        Every matter begins with intake, conflict review, scope review, and written engagement approval before representation begins.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <article class="grid overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-[0_24px_70px_rgba(15,36,134,0.12)] lg:grid-cols-[0.78fr_1.22fr]">
                    <div class="orina-image-frame relative min-h-[24rem] rounded-none sm:min-h-[28rem] lg:min-h-full">
                        <div class="absolute inset-0">
                            <x-public.responsive-image
                                :src="$secondaryImage"
                                :alt="$title . ' service consultation'"
                                :fallback="config('site-images.professional_workspace')"
                            />
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-[#07144F]/95 via-[#0F2486]/35 to-transparent" aria-hidden="true"></div>
                        <div class="absolute inset-x-0 bottom-0 p-7 text-white sm:p-9 lg:p-10">
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#F1C453]">
                                Engagement scope
                            </p>
                            <p class="mt-3 max-w-lg font-serif text-xl font-bold leading-snug sm:text-2xl">
                                Service details are tailored to the client and the approved legal engagement.
                            </p>
                            <p class="mt-4 max-w-lg text-sm font-medium leading-7 text-white/90 sm:text-base">
                                This page summarizes common workstreams for the service area. The exact legal work, timeline, communications, and deliverables depend on the client facts and the approved engagement scope.
                            </p>
                        </div>
                    </div>

                    <div class="relative overflow-hidden bg-gradient-to-br from-white via-[#F9FFFF] to-[#EEF3FF] p-7 sm:p-10 lg:p-12">
                        <div class="pointer-events-none absolute -right-20 -top-20 h-56 w-56 rounded-full {{ $isBusiness ? 'bg-[#D6A23A]/10' : 'bg-[#0F2486]/10' }} blur-3xl" aria-hidden="true"></div>

                        <div class="relative flex items-center gap-3">
                            <span class="h-px w-10" style="background-color: {{ $practiceColor }}" aria-hidden="true"></span>
                            <p class="text-xs font-bold uppercase tracking-[0.16em]" style="color: {{ $practiceColor }}">
                                Service details
                            </p>
                        </div>

                        <h2 class="relative mt-5 font-serif text-3xl font-bold leading-tight text-slate-950 sm:text-4xl">
                            What this service can include
                        </h2>

                        <p class="relative mt-5 max-w-3xl leading-8 text-slate-600">
                            The following are common legal workstreams within {{ strtolower($title) }}. The appropriate services and deliverables depend on the client’s circumstances and approved engagement scope.
                        </p>

                        <div class="relative mt-7 grid gap-3 sm:grid-cols-2">
                            @foreach ($items as $item)
                                <div class="group flex min-h-14 items-center gap-3 rounded-lg border border-slate-200/90 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-[0_5px_16px_rgba(15,23,42,0.04)] transition hover:border-[color:var(--service-accent)] hover:shadow-[0_8px_22px_rgba(15,36,134,0.09)]" style="--service-accent: {{ $practiceColor }};">
                                    <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full transition {{ $isBusiness ? 'bg-[#B7791F]/10 text-[#94600F] group-hover:bg-[#B7791F]' : 'bg-[#0F2486]/10 text-[#0F2486] group-hover:bg-[#0F2486]' }} group-hover:text-white" aria-hidden="true">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="m5 12 4 4L19 6" /></svg>
                                    </span>
                                    <span>{{ $item }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <section class="relative overflow-hidden bg-white py-20 sm:py-24">
            <div class="pointer-events-none absolute -right-28 top-8 h-72 w-72 rounded-full {{ $isBusiness ? 'bg-[#D6A23A]/10' : 'bg-[#0F2486]/10' }} blur-3xl" aria-hidden="true"></div>

            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="text-xs font-bold uppercase tracking-wide" style="color: {{ $practiceColor }}">
                        How representation begins
                    </p>
                    <h2 class="mt-4 font-serif text-3xl font-bold leading-tight text-slate-950 sm:text-4xl">
                        A clear path from consultation to engagement.
                    </h2>
                    <p class="mt-5 leading-8 text-slate-600">
                        Each matter moves through a deliberate review process so the legal need, appropriate scope, and terms of representation are understood before work begins.
                    </p>
                </div>

                <div class="relative mt-14">
                    <div class="absolute left-[16.666%] right-[16.666%] top-0 hidden h-px bg-gradient-to-r {{ $isBusiness ? 'from-[#B7791F]/30 via-[#B7791F] to-[#B7791F]/30' : 'from-[#0F2486]/30 via-[#0F2486] to-[#0F2486]/30' }} lg:block" aria-hidden="true"></div>

                    <div class="relative grid gap-6 lg:grid-cols-3">
                        @foreach ([
                                ['title' => 'Consultation', 'label' => 'Understand the need', 'text' => 'The initial conversation helps identify the legal issue, the relevant facts, and the documents or decisions that may affect next steps.'],
                                ['title' => 'Scope review', 'label' => 'Confirm the engagement', 'text' => 'The firm reviews conflicts, licensing considerations, professional-responsibility rules, client facts, and the appropriate engagement scope.'],
                                ['title' => 'Representation', 'label' => 'Begin legal work', 'text' => 'Legal work begins only after the firm approves the matter and the client signs the applicable engagement agreement.'],
                            ] as $step)
                            <article class="orina-card-hover orina-process-card group relative rounded-2xl border border-slate-200 bg-white px-6 pb-7 pt-12 text-center shadow-sm sm:px-8">
                                <span class="absolute left-1/2 top-0 inline-flex h-16 w-16 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border-4 border-white font-serif text-lg font-bold text-white shadow-lg {{ $isBusiness ? 'bg-[#B7791F]' : 'bg-[#0F2486]' }}">
                                    {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </span>

                                <p class="text-xs font-bold uppercase tracking-wide" style="color: {{ $practiceColor }}">
                                    {{ $step['label'] }}
                                </p>
                                <h3 class="mt-3 font-serif text-2xl font-bold text-slate-950">
                                    {{ $step['title'] }}
                                </h3>
                                <p class="mt-4 text-sm leading-7 text-slate-600">
                                    {{ $step['text'] }}
                                </p>
                            </article>
                        @endforeach
                    </div>
                </div>

                <div class="mt-10 overflow-hidden rounded-xl border border-slate-200 bg-[#F9FFFF] shadow-sm">
                    <div class="flex flex-col sm:flex-row">
                        <div class="flex shrink-0 items-center gap-3 px-6 py-5 text-white sm:w-64 {{ $isBusiness ? 'bg-[#B7791F]' : 'bg-[#0F2486]' }}">
                            <x-icons.icon name="shield" />
                            <p class="font-serif text-lg font-bold">Engagement scope</p>
                        </div>
                        <p class="px-6 py-5 text-sm leading-7 text-slate-600 sm:px-8">
                            The scope of any engagement depends on conflict review, attorney licensing requirements, applicable professional-responsibility rules, the governing law, client facts, and the signed engagement agreement.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        @isset($note)
            <section class="relative overflow-hidden bg-gradient-to-br from-[#07144F] via-[#0F2486] to-[#223389] py-14 text-white sm:py-16">
                <div class="pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full bg-[#D6A23A]/15 blur-3xl" aria-hidden="true"></div>
                <div class="pointer-events-none absolute bottom-0 left-0 h-px w-full bg-gradient-to-r from-transparent via-[#D6A23A]/70 to-transparent" aria-hidden="true"></div>
                <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col gap-5 rounded-2xl border border-white/15 bg-white/[0.07] p-6 shadow-[0_24px_60px_rgba(3,10,45,0.28)] backdrop-blur-sm sm:flex-row sm:items-start sm:p-8">
                        <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-[#D6A23A]/40 bg-[#D6A23A]/15 text-[#F1C453]">
                            <x-icons.icon name="scale" class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#F1C453]">Legal guidance boundary</p>
                            <p class="mt-3 max-w-5xl text-sm font-medium leading-7 text-blue-50 sm:text-base sm:leading-8">{{ $note }}</p>
                        </div>
                    </div>
                </div>
            </section>
        @endisset
    </div>
@endsection
