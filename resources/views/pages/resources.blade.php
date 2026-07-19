@extends('layouts.public')

@section('title', 'Legal Resources | Orina Law P.C.')

@section(
    'meta_description',
    'Context-aware immigration, privacy, compliance, healthcare privacy, AI governance, cybersecurity legal preparedness, and technology contract resources from Orina Law P.C.'
)

@section('content')
    @php
        $fallbackImage = asset('images/placeholders/legal-placeholder.webp');
        $resources = [
            [
                'title' => 'Immigration',
                'summary' => 'Guides for family petitions, adjustment of status, naturalization, humanitarian matters, supporting documents, agency notices, and consultation preparation.',
                'image' => asset('images/home/resource-immigration.webp'),
                'href' => route('immigration.index'),
            ],
            [
                'title' => 'Data Privacy',
                'summary' => 'Plain-language resources on privacy notices, consumer requests, data inventories, retention, impact assessments, tracking technologies, and cross-border data issues.',
                'image' => asset('images/home/privacy-compliance-placeholder.webp'),
                'href' => route('privacy-compliance.data-privacy'),
            ],
            [
                'title' => 'Healthcare Compliance',
                'summary' => 'Healthcare privacy topics including HIPAA privacy and security coordination, business associate agreements, workforce training, vendor compliance, and incident preparedness.',
                'image' => asset('images/home/resource-healthcare.webp'),
                'href' => route('privacy-compliance.healthcare'),
            ],
            [
                'title' => 'AI Governance',
                'summary' => 'Practical updates for acceptable-use policies, AI risk assessments, vendor review, privacy issues in AI systems, training, and human oversight.',
                'image' => asset('images/home/resource-ai-governance.webp'),
                'href' => route('privacy-compliance.ai-governance'),
            ],
        ];
    @endphp

    <div class="bg-[#F9FFFF]">
        <section class="bg-white py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="max-w-4xl">
                    <p class="text-xs font-bold uppercase text-[#B7791F]">
                        Legal Resources
                    </p>

                    <h1 class="mt-5 font-serif text-4xl font-bold leading-tight text-slate-950 sm:text-5xl">
                        Practical guidance for informed decisions.
                    </h1>

                    <p class="mt-6 text-lg leading-8 text-slate-700">
                        Resources are organized by practice and subject so visitors can find relevant legal information quickly. The articles and checklists prepared for this section will support education only and will not replace legal advice for a specific situation.
                    </p>
                </div>
            </div>
        </section>

        <section class="py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid items-start gap-6 lg:grid-cols-2">
                    @foreach ($resources as $resource)
                        <article class="orina-card-hover overflow-hidden rounded-lg border border-slate-200 bg-white">
                            <div class="orina-image-frame aspect-[5/2] rounded-none">
                                <x-public.responsive-image
                                    :src="$resource['image']"
                                    :alt="$resource['title'] . ' legal resource thumbnail'"
                                    :fallback="$fallbackImage"
                                    loading="eager"
                                />
                            </div>

                            <div class="p-7">
                                <h2 class="font-serif text-2xl font-bold text-slate-950">
                                    {{ $resource['title'] }}
                                </h2>

                                <p class="mt-4 leading-8 text-slate-600">
                                    {{ $resource['summary'] }}
                                </p>

                                <a href="{{ $resource['href'] }}" class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-[#0F2486]">
                                    View related service
                                    <span aria-hidden="true">→</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-12 rounded-lg border border-[#D6A23A]/35 bg-white p-6">
                    <p class="text-sm leading-7 text-slate-600">
                        Website resources are informational only. Do not rely on them as legal advice, and do not send confidential, privileged, sensitive, or time-critical information through general website forms.
                    </p>
                </div>
            </div>
        </section>
    </div>
@endsection
