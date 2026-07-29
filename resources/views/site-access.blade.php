<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Private staging access | Orina Law P.C.</title>
    <link rel="icon" type="image/png" href="{{ asset('images/brand/orina-law-icon.min.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#07144F] font-sans text-slate-800 antialiased">
    <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-10">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(214,162,58,0.22),transparent_32%),radial-gradient(circle_at_bottom_left,rgba(34,51,137,0.8),transparent_42%)]" aria-hidden="true"></div>
        <div class="relative w-full max-w-md rounded-2xl border border-white/15 bg-white p-7 shadow-2xl sm:p-10">
            <img src="{{ asset('images/brand/orina-law-logo.min.png') }}" alt="Orina Law P.C." class="mx-auto h-20 w-auto">
            <p class="mt-7 text-center text-xs font-bold uppercase tracking-[0.2em] text-[#B7791F]">Private staging website</p>
            <h1 class="mt-4 text-center font-serif text-3xl font-bold leading-[1.3] text-slate-950">Enter the review password</h1>
            <p class="mt-4 text-center text-sm leading-7 text-slate-600">This website is restricted while legal, content, design, mobile, and form testing are completed.</p>

            <form method="POST" action="{{ route('site-access.store') }}" class="mt-8 grid gap-5">
                @csrf
                <label class="grid gap-2 text-sm font-bold text-slate-700">
                    Staging password
                    <input type="password" name="password" required autofocus autocomplete="current-password" class="rounded-md border-slate-300 px-4 py-3 focus:border-[#0F2486] focus:ring-[#0F2486]">
                </label>
                @error('password')<p class="text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
                <button class="rounded-md bg-[#0F2486] px-6 py-4 text-sm font-bold text-white transition hover:bg-[#223389]">Enter website</button>
            </form>
        </div>
    </main>
</body>
</html>
