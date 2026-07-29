@extends('layouts.public')

@section('title', $title.' | Orina Law P.C.')
@section('meta_description', $summary)
@if(($imageIsUrl ?? false) && filled($imagePath))
    @section('meta_image', $imagePath)
@endif

@section('content')
    <div class="orina-home bg-[#F9FFFF]">
        <section class="bg-white {{ ($imageIsUrl ?? false) ? 'pb-8 pt-10 sm:pb-10 sm:pt-12' : 'py-16 sm:py-20' }}">
            @if($imageIsUrl ?? false)
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    @php
                        $resourceCategorySlug = collect(config('legal-resources.categories', []))
                            ->search(fn ($category) => $category['label'] === $eyebrow);
                    @endphp
                    <div class="mb-5 flex justify-start">
                        <a href="{{ route('resources', $resourceCategorySlug ? ['category' => $resourceCategorySlug] : []) }}" class="inline-flex items-center gap-2 rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-[#0F2486] shadow-sm transition hover:border-[#0F2486] hover:bg-blue-50">
                            <span aria-hidden="true">←</span>
                            Back to Resources
                        </a>
                    </div>
                    <div class="orina-image-frame mx-auto aspect-square w-full max-w-3xl overflow-hidden rounded-2xl border border-slate-200 bg-[#EEF3FF] p-4 shadow-[0_24px_60px_rgba(15,36,134,0.15)] sm:p-6">
                        <x-public.responsive-image
                            :src="$imagePath ?: config('site-images.professional_workspace')"
                            :alt="$title"
                            :fallback="config('site-images.privacy_compliance')"
                            fit="contain"
                            loading="eager"
                        />
                    </div>
                    <div class="mt-8 max-w-4xl">
                        @if ($eyebrow)<p class="text-xs font-bold uppercase tracking-wide text-[#B7791F]">{{ $eyebrow }}</p>@endif
                        <h1 class="mt-4 font-serif text-4xl font-bold text-slate-950 sm:text-5xl">{{ $title }}</h1>
                        @if ($summary)<p class="mt-6 text-lg leading-8 text-slate-600">{{ $summary }}</p>@endif
                    </div>
                </div>
            @else
                <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-[1.1fr_0.9fr] lg:px-8">
                    <div>
                        @if ($eyebrow)<p class="text-xs font-bold uppercase tracking-wide text-[#B7791F]">{{ $eyebrow }}</p>@endif
                        <h1 class="mt-4 font-serif text-4xl font-bold text-slate-950 sm:text-5xl">{{ $title }}</h1>
                        @if ($summary)<p class="mt-6 max-w-3xl text-lg leading-8 text-slate-600">{{ $summary }}</p>@endif
                    </div>
                    <div class="orina-image-frame aspect-[16/10] overflow-hidden rounded-xl shadow-lg">
                        <x-public.responsive-image
                            :src="$imagePath ? asset('storage/'.$imagePath) : config('site-images.professional_workspace')"
                            :alt="$title"
                            :fallback="config('site-images.privacy_compliance')"
                            loading="eager"
                        />
                    </div>
                </div>
            @endif
        </section>
        <section class="{{ ($imageIsUrl ?? false) ? 'pb-16 pt-4 sm:pb-20 sm:pt-6' : 'py-16 sm:py-20' }}">
            <div class="mx-auto {{ ($imageIsUrl ?? false) ? 'max-w-6xl' : 'max-w-4xl' }} px-4 sm:px-6 lg:px-8">
                <article class="rounded-2xl border border-slate-200/80 bg-white p-7 shadow-[0_18px_45px_rgba(15,36,134,0.08)] sm:p-10 lg:p-12">
                    <div class="managed-rich-content">{!! $content !!}</div>
                    @if ($attachmentPath ?? null)
                        <div class="mt-10 border-t border-slate-200 pt-7">
                            <a href="{{ asset('storage/'.$attachmentPath) }}" download="{{ $attachmentName }}" class="inline-flex items-center gap-3 rounded-lg bg-[#0F2486] px-5 py-3 text-sm font-bold text-white hover:bg-[#223389]">
                                Download {{ $attachmentName }}
                                @if($attachmentSize)<span class="font-normal text-blue-100">({{ Number::fileSize($attachmentSize) }})</span>@endif
                            </a>
                        </div>
                    @endif
                </article>
            </div>
        </section>
        @if($imageIsUrl ?? false)
            <a href="#main-content" data-back-to-top class="pointer-events-none fixed bottom-5 right-5 z-40 inline-flex translate-y-3 items-center gap-2 rounded-full bg-[#0F2486] px-4 py-3 text-sm font-bold text-white opacity-0 shadow-xl transition duration-200 hover:bg-[#223389] focus:pointer-events-auto focus:translate-y-0 focus:opacity-100 sm:bottom-7 sm:right-7">
                <span aria-hidden="true">↑</span>
                Back to top
            </a>
        @endif
    </div>
@endsection
