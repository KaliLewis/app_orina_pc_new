@extends('layouts.public')

@section('title', 'Legal Resources | Orina Law P.C.')
@section('meta_description', 'Immigration, privacy, compliance, healthcare, AI governance, cybersecurity legal preparedness, and technology contract resources from Orina Law P.C.')

@section('content')
    <div data-static-render class="bg-[#F9FFFF]">
        <section class="relative min-h-[28rem] overflow-hidden bg-[#07144F] text-white sm:min-h-[34rem]">
            <img src="{{ asset('images/resources/new-york-city-skyline-hero.webp') }}" alt="" class="absolute inset-0 h-full w-full object-cover object-center" fetchpriority="high">
            <div class="absolute inset-0 bg-gradient-to-r from-[#07144F]/95 via-[#0F2486]/72 to-[#07144F]/20" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#07144F]/70 via-transparent to-[#07144F]/15" aria-hidden="true"></div>
            <div class="pointer-events-none absolute inset-y-0 left-[7%] w-px bg-gradient-to-b from-transparent via-white/30 to-transparent" aria-hidden="true"></div>

            <div class="relative mx-auto flex min-h-[28rem] max-w-7xl items-center px-4 pb-16 pt-14 sm:min-h-[34rem] sm:px-6 sm:pb-20 sm:pt-20 lg:px-8">
                <div class="max-w-4xl border-l-4 border-[#D6A23A] pl-6 sm:pl-8">
                    <div class="flex items-center gap-3">
                        <span class="h-px w-10 bg-[#D6A23A]"></span>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#F1C453]">Legal Resources</p>
                    </div>
                    <h1 class="mt-5 max-w-3xl font-serif text-4xl font-bold leading-tight text-white drop-shadow-sm sm:text-5xl lg:text-6xl">Practical guidance for informed decisions.</h1>
                    <p class="mt-6 max-w-3xl text-lg leading-8 text-blue-50 drop-shadow-sm">Search practical articles, checklists, and planning guides by topic. These materials support informed conversations and preparation, but do not replace advice about a specific matter.</p>
                </div>
            </div>
        </section>

        <section class="pb-16 pt-0 sm:pb-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <form data-resource-search action="{{ route('resources') }}" method="GET" class="relative z-10 -mt-6 mb-10 grid gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-[0_20px_50px_rgba(15,36,134,0.10)] md:grid-cols-[minmax(0,1fr)_18rem_auto] md:items-end sm:p-6">
                    <label class="grid min-w-0 gap-2 text-sm font-bold text-slate-700">
                        Search resources
                        <input data-resource-search-input type="search" name="q" value="{{ $search }}" placeholder="Search by topic, question, or keyword…" autocomplete="off" class="min-w-0 w-full rounded-md border-slate-300 focus:border-[#0F2486] focus:ring-[#0F2486]">
                    </label>
                    <label class="grid min-w-0 gap-2 text-sm font-bold text-slate-700">
                        Category
                        <select data-resource-category name="category" class="min-w-0 w-full rounded-md border-slate-300 focus:border-[#0F2486] focus:ring-[#0F2486]">
                            <option value="">All categories</option>
                            @foreach($categories as $categorySlug => $category)
                                <option value="{{ $categorySlug }}" @selected($selectedCategory === $categorySlug)>{{ $category['label'] }}</option>
                            @endforeach
                        </select>
                    </label>
                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 rounded-md bg-[#0F2486] px-5 py-3 text-sm font-bold text-white md:flex-none">Search</button>
                        <a href="{{ route('resources') }}" class="inline-flex items-center rounded-md border border-slate-300 px-4 py-3 text-sm font-bold text-slate-600">Clear</a>
                    </div>
                    <p data-resource-search-status class="sr-only" aria-live="polite"></p>
                </form>

                <div data-resource-results>
                    @include('pages.partials.resource-results')
                </div>

                <div class="mt-12 flex items-start gap-4 rounded-xl border border-[#D6A23A]/35 bg-[#fffaf0] p-6">
                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#B7791F]/10 text-[#94600F]"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v4m0 4h.01M10.3 4.9 2.8 18a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3L13.7 4.9a2 2 0 0 0-3.4 0Z"/></svg></span>
                    <p class="text-sm leading-7 text-slate-600">Website resources are informational only. Do not rely on them as legal advice, and do not send confidential, privileged, sensitive, or time-critical information through general website forms.</p>
                </div>
            </div>
        </section>
    </div>
@endsection
