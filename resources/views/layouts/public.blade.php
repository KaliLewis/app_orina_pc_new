<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    @php
        $seoTitle = trim($__env->yieldContent('title', 'Orina Law P.C. | Immigration, Privacy & Compliance Attorneys'));
        $seoDescription = trim($__env->yieldContent(
            'meta_description',
            'Orina Law P.C. provides immigration representation and attorney-led privacy and compliance counsel.'
        ));
        $canonicalUrl = trim($__env->yieldContent('canonical_url', request()->url()));
        $siteUrl = request()->getSchemeAndHttpHost();
        $seoImage = trim($__env->yieldContent('meta_image', asset('images/brand/orina-law-logo.min.png')));
        if (str_starts_with($seoImage, '/')) {
            $seoImage = $siteUrl.$seoImage;
        }
        $organizationId = $siteUrl.'/#organization';
        $resource = request()->routeIs('resources.show') ? request()->route('resource') : null;
        $structuredData = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'LegalService',
                '@id' => $organizationId,
                'name' => 'Orina Law P.C.',
                'url' => $siteUrl,
                'logo' => asset('images/brand/orina-law-logo.min.png'),
                'image' => asset('images/brand/orina-law-logo.min.png'),
                'telephone' => '+1-617-781-9054',
                'email' => 'info@orinalaw.com',
                'areaServed' => ['@type' => 'Country', 'name' => 'United States'],
                'knowsAbout' => [
                    'Immigration law',
                    'Data privacy law',
                    'Regulatory compliance',
                    'Healthcare privacy and HIPAA',
                    'Artificial intelligence governance',
                    'Cybersecurity legal preparedness',
                    'Technology and data contracts',
                ],
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                '@id' => $siteUrl.'/#website',
                'url' => $siteUrl,
                'name' => 'Orina Law P.C.',
                'publisher' => ['@id' => $organizationId],
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => $siteUrl.'/resources?q={search_term_string}',
                    'query-input' => 'required name=search_term_string',
                ],
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => $resource ? 'Article' : 'WebPage',
                '@id' => $canonicalUrl.'#webpage',
                'url' => $canonicalUrl,
                'name' => $seoTitle,
                'description' => $seoDescription,
                'isPartOf' => ['@id' => $siteUrl.'/#website'],
                'about' => ['@id' => $organizationId],
                'primaryImageOfPage' => [
                    '@type' => 'ImageObject',
                    'url' => $seoImage,
                ],
                ...($resource ? [
                    'headline' => $resource->title,
                    'datePublished' => $resource->created_at?->toIso8601String(),
                    'dateModified' => $resource->updated_at?->toIso8601String(),
                    'author' => ['@id' => $organizationId],
                    'publisher' => ['@id' => $organizationId],
                    'articleSection' => $resource->category,
                ] : []),
            ],
        ];
    @endphp

    <meta name="description" content="{{ $seoDescription }}">
    <meta name="robots" content="{{ filled(config('site-access.password')) || request()->filled('q') ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    <meta property="og:type" content="{{ $resource ? 'article' : 'website' }}">
    <meta property="og:site_name" content="Orina Law P.C.">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:image:alt" content="{{ $seoTitle }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">

    <meta name="theme-color" content="#0F2486">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Orina Law">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $seoTitle }}</title>

    <link rel="icon" type="image/png" href="{{ asset('images/brand/orina-law-icon.min.png') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/pwa/icon-192.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800;900&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @foreach($structuredData as $schema)
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endforeach

    @stack('head')
</head>

<body class="public-site flex min-h-screen flex-col bg-[#F9FFFF] font-sans text-slate-800 antialiased" x-data="{ mobileNavigationOpen: false }">
    <a href="#main-content"
        class="sr-only fixed left-4 top-4 z-[100] rounded-md bg-[#0F2486] px-4 py-3 text-sm font-semibold text-white focus:not-sr-only">
        Skip to main content
    </a>

    <x-public.header />

    <main id="main-content" class="flex-1 overflow-hidden">
        @yield('content')
    </main>

    <x-public.footer />

    <x-public.consultation-drawer />
    <x-public.payment-drawer />

    @stack('scripts')
</body>

</html>
