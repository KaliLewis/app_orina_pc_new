@extends('layouts.public')

@section('title', $title . ' | Orina Law P.C.')
@section('meta_description', $intro)

@section('content')
    <div class="orina-home bg-[#F9FFFF]">
        <section class="relative overflow-hidden bg-[#0F2486] py-16 text-white sm:py-20">
            <div class="absolute right-0 top-0 h-full w-1/3 bg-[#D6A23A]/10" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <p class="text-xs font-bold uppercase tracking-wide text-[#D6A23A]">Orina Law P.C.</p>
                <h1 class="mt-4 font-serif text-4xl font-bold leading-tight sm:text-5xl">{{ $title }}</h1>
                <p class="mt-5 max-w-3xl text-lg leading-8 text-blue-100">{{ $intro }}</p>
            </div>
        </section>

        <section class="py-16 sm:py-20">
            <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-5">
                    @foreach ($sections as [$heading, $content])
                        <article class="rounded-lg border border-slate-200 bg-white p-7 shadow-sm sm:p-9">
                            <h2 class="font-serif text-2xl font-bold text-slate-950">{{ $heading }}</h2>
                            <p class="mt-4 leading-8 text-slate-600">{{ $content }}</p>
                        </article>
                    @endforeach
                </div>
                <p class="mt-8 text-sm leading-7 text-slate-500">Last reviewed {{ now()->format('F Y') }}. Contact <a href="mailto:info@orinalaw.com" class="font-semibold text-[#0F2486] underline">info@orinalaw.com</a> or call <a href="tel:+16177819054" class="font-semibold text-[#0F2486] underline">+1 (617) 781-9054</a> with questions.</p>
            </div>
        </section>
    </div>
@endsection
