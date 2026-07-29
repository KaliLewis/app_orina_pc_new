<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow, noarchive">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="theme-color" content="#0F2486">
    <meta name="inline-image-upload-url" content="{{ route('admin.editor-images.store') }}">

    <title>{{ config('app.name', 'Orina Law P.C.') }} | Administration</title>

    <link rel="icon" type="image/png" href="{{ asset('images/brand/orina-law-icon.min.png') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/pwa/icon-192.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Libre+Baskerville:wght@400;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[radial-gradient(circle_at_top_right,_#e8eefc_0,_#f5f7fb_32rem)] font-sans text-slate-900 antialiased">
    <div class="min-h-screen">
        @include('layouts.navigation')

        @isset($header)
            <header class="border-b border-slate-200/80 bg-white/85 shadow-sm backdrop-blur">
                <div class="mx-auto max-w-7xl px-4 py-7 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main>
            {{ $slot }}
        </main>
    </div>
</body>

</html>
