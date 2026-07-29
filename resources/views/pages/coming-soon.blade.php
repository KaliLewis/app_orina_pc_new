@extends('layouts.public')

@section('title', $title . ' | Orina Law P.C.')

@section('content')
    @php
        $practice = $practice ?? null;
        $isPrivacy = $practice === 'privacy';
        $isImmigration = $practice === 'immigration';
    @endphp

    <section class="bg-white py-24">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg border border-slate-200 bg-[#F9FFFF] p-8 text-center sm:p-12">
                <p class="text-xs font-bold uppercase text-[#B7791F]">
                    Orina Law P.C.
                </p>

                <h1 class="mt-5 font-serif text-4xl font-bold text-slate-950 sm:text-5xl">
                    {{ $title }}
                </h1>

                <p class="mx-auto mt-6 max-w-3xl leading-8 text-slate-600">
                    {{ $description ?? 'This page is being expanded with additional legal information, consultation details, and next-step guidance for Orina Law P.C. visitors.' }}
                </p>

                <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row">
                    @if ($isImmigration)
                        <button type="button" data-consultation-trigger data-practice="immigration"
                            class="inline-flex items-center justify-center rounded-md bg-[#0F2486] px-6 py-4 text-sm font-bold text-white">
                            Open Immigration Consultation
                        </button>
                    @elseif ($isPrivacy)
                        <button type="button" data-consultation-trigger data-practice="privacy"
                            class="inline-flex items-center justify-center rounded-md bg-[#B7791F] px-6 py-4 text-sm font-bold text-white">
                            Open Privacy, Compliance & Audit Consultation
                        </button>
                    @else
                        <a href="{{ route('resources') }}"
                            class="inline-flex items-center justify-center rounded-md bg-[#0F2486] px-6 py-4 text-sm font-bold text-white">
                            Visit Resources
                        </a>
                    @endif

                    <a href="{{ route('home') }}"
                        class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-6 py-4 text-sm font-bold text-[#0F2486]">
                        Return Home
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
