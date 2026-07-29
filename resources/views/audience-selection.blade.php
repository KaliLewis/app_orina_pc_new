<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Choose your legal services | Orina Law P.C.</title>
    <meta name="description" content="Choose the Orina Law P.C. experience that matches your legal needs.">
    <link rel="icon" type="image/png" href="{{ asset('images/brand/orina-law-icon.min.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5F7FB] font-sans text-slate-800 antialiased">
    <main class="relative min-h-screen overflow-hidden px-4 py-8 sm:px-6 sm:py-12 lg:py-16">
        <div class="absolute inset-x-0 top-0 h-[42%] bg-[#0F2486]" aria-hidden="true"></div>
        <div class="absolute right-0 top-0 h-[42%] w-1/2 bg-[#223389] opacity-80 [clip-path:polygon(32%_0,100%_0,100%_100%,0_100%)]" aria-hidden="true"></div>
        <div class="absolute -left-32 top-20 h-80 w-80 rounded-full bg-[#D6A23A]/15 blur-3xl" aria-hidden="true"></div>

        <div class="relative mx-auto w-full max-w-6xl">
            <div class="text-center text-white">
                <span class="inline-flex rounded-xl border border-white/20 bg-white p-3 shadow-xl">
                    <img src="{{ asset('images/brand/orina-law-logo.min.png') }}" alt="Orina Law P.C." class="h-14 w-auto sm:h-16">
                </span>
                <p class="mt-6 text-xs font-bold uppercase tracking-[0.22em] text-[#D6A23A]">Welcome to Orina Law P.C.</p>
                <h1 class="mx-auto mt-4 max-w-4xl font-serif text-3xl font-bold leading-[1.3] sm:text-5xl sm:leading-[1.22]">What kind of legal support are you looking for?</h1>
                <p class="mx-auto mt-5 max-w-2xl text-base leading-7 text-blue-100 sm:text-lg sm:leading-8">Choose the path that fits your needs. Your pages, navigation, resources, and consultation experience will be tailored to that selection.</p>
            </div>

            <div class="mt-9 grid gap-5 md:grid-cols-2 lg:mt-12">
                <form method="POST" action="{{ route('audience.store') }}">
                    @csrf
                    <input type="hidden" name="audience" value="individual">
                    <button class="group h-full w-full overflow-hidden rounded-xl border border-white/40 bg-white text-left shadow-2xl transition hover:-translate-y-1 hover:border-[#D6A23A] focus:outline-none focus:ring-4 focus:ring-[#D6A23A]/50">
                        <span class="relative block aspect-[16/7] overflow-hidden bg-slate-200">
                            <img src="{{ asset('images/home/immigration-family.webp') }}" alt="Family receiving immigration guidance" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            <span class="absolute inset-0 bg-gradient-to-t from-slate-950/55 to-transparent"></span>
                            <span class="absolute bottom-4 left-5 inline-flex h-12 w-12 items-center justify-center rounded-lg bg-white text-[#0F2486] shadow-lg"><x-icons.icon name="family" class="h-6 w-6" /></span>
                        </span>
                        <span class="block p-6 sm:p-8">
                            <span class="block text-xs font-bold uppercase tracking-wide text-[#B7791F]">For individuals and families</span>
                            <span class="mt-2 block font-serif text-2xl font-bold leading-snug text-slate-950 sm:text-3xl">Immigration legal services</span>
                            <span class="mt-3 block leading-7 text-slate-600">Guidance for family immigration, adjustment of status, citizenship, and humanitarian matters.</span>
                            <span class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-[#0F2486]">Enter Immigration Services <span class="transition group-hover:translate-x-1" aria-hidden="true">→</span></span>
                        </span>
                    </button>
                </form>

                <form method="POST" action="{{ route('audience.store') }}">
                    @csrf
                    <input type="hidden" name="audience" value="business">
                    <button class="group h-full w-full overflow-hidden rounded-xl border border-white/40 bg-white text-left shadow-2xl transition hover:-translate-y-1 hover:border-[#D6A23A] focus:outline-none focus:ring-4 focus:ring-[#D6A23A]/50">
                        <span class="relative block aspect-[16/7] overflow-hidden bg-slate-200">
                            <img src="{{ asset('images/home/business-compliance.webp') }}" alt="Business leaders reviewing privacy and compliance obligations" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            <span class="absolute inset-0 bg-gradient-to-t from-slate-950/55 to-transparent"></span>
                            <span class="absolute bottom-4 left-5 inline-flex h-12 w-12 items-center justify-center rounded-lg bg-white text-[#B7791F] shadow-lg"><x-icons.icon name="briefcase" class="h-6 w-6" /></span>
                        </span>
                        <span class="block p-6 sm:p-8">
                            <span class="block text-xs font-bold uppercase tracking-wide text-[#B7791F]">For businesses and organizations</span>
                            <span class="mt-2 block font-serif text-2xl font-bold leading-snug text-slate-950 sm:text-3xl">Privacy & Compliance counsel</span>
                            <span class="mt-3 block leading-7 text-slate-600">Attorney-led privacy, regulatory compliance, healthcare, AI governance, cybersecurity preparedness, and contract support.</span>
                            <span class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-[#B7791F]">Enter Privacy & Compliance <span class="transition group-hover:translate-x-1" aria-hidden="true">→</span></span>
                        </span>
                    </button>
                </form>
            </div>

            <p class="mx-auto mt-7 max-w-3xl text-center text-xs leading-6 text-slate-500">Your selection is stored only for this browsing session and can be changed later using the Switch control.</p>
        </div>
    </main>
</body>
</html>
