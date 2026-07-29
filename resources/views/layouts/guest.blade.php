<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="theme-color" content="#0F2486">

    <title>{{ config('app.name', 'Orina Law P.C.') }} | Secure Access</title>

    <link rel="icon" type="image/png" href="{{ asset('images/brand/orina-law-icon.min.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Libre+Baskerville:wght@400;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F9FFFF] font-sans text-slate-900 antialiased">
    <main class="grid min-h-screen lg:grid-cols-[0.9fr_1.1fr]">
        <section class="relative hidden overflow-hidden bg-[#0F2486] bg-cover bg-center px-10 py-12 text-white lg:flex lg:flex-col lg:justify-between" style="background-image: linear-gradient(145deg, rgba(7,20,79,.96), rgba(15,36,134,.86)), url('{{ config('site-images.professional_workspace') }}')">
            <a href="{{ route('home') }}" class="relative inline-flex w-fit">
                <img src="{{ asset('images/brand/orina-law-logo.min.png') }}" alt="Orina Law P.C." class="h-14 w-auto object-contain">
            </a>

            <div class="relative max-w-xl">
                <p class="text-xs font-bold uppercase text-[#D6A23A]">
                    Secure firm access
                </p>

                <h1 class="mt-5 font-serif text-4xl font-bold leading-tight">
                    Orina Law P.C. administrative portal
                </h1>

                <p class="mt-5 leading-8 text-blue-100">
                    The same visual system used across the public site now carries into account and administrative workflows.
                </p>
            </div>

            <div class="relative grid gap-4">
                @foreach ([
                        ['icon' => 'shield', 'title' => 'Protected Access'],
                        ['icon' => 'briefcase', 'title' => 'Firm Operations'],
                        ['icon' => 'scale', 'title' => 'Legal Theme'],
                    ] as $item)
                    <div class="flex items-center gap-3 rounded-lg border border-white/15 bg-white/10 p-4">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-[#D6A23A]">
                            <x-icons.icon :name="$item['icon']" />
                        </span>

                        <span class="text-sm font-bold">{{ $item['title'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="flex min-h-screen items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
            <div class="w-full max-w-md">
                <div class="mb-8 text-center lg:hidden">
                    <a href="{{ route('home') }}" class="inline-flex">
                        <img src="{{ asset('images/brand/orina-law-logo.min.png') }}" alt="Orina Law P.C." class="h-14 w-auto object-contain">
                    </a>
                </div>

                <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-soft sm:p-8">
                    {{ $slot }}
                </div>

                <p class="mt-6 text-center text-xs leading-6 text-slate-500">
                    Authorized use only. Return to the public site at
                    <a href="{{ route('home') }}" class="font-bold text-[#0F2486]">orinalaw.com</a>.
                </p>
            </div>
        </section>
    </main>
</body>

</html>
