<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="@yield(
        'meta_description',
        'Orina Law P.C. provides immigration representation and attorney-led privacy and compliance counsel.'
    )">

    <meta name="theme-color" content="#0F2486">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @yield('title', 'Orina Law P.C. | Immigration, Privacy & Compliance Attorneys')
    </title>

    <link rel="icon" type="image/png" href="{{ asset('images/brand/orina-law-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Libre+Baskerville:wght@400;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>

<body class="min-h-screen bg-[#F9FFFF] font-sans text-slate-800 antialiased" x-data="{ mobileNavigationOpen: false }">
    <a href="#main-content"
        class="sr-only fixed left-4 top-4 z-[100] rounded-md bg-[#0F2486] px-4 py-3 text-sm font-semibold text-white focus:not-sr-only">
        Skip to main content
    </a>

    <x-public.header />

    <main id="main-content">
        @yield('content')
    </main>

    <x-public.footer />

    <x-public.consultation-drawer />

    @stack('scripts')
</body>

</html>
