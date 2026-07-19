<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-bold uppercase text-[#B7791F]">
            Administration
        </p>

        <h2 class="mt-2 font-serif text-3xl font-bold leading-tight text-slate-950">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="p-8">
                    <p class="text-sm font-bold uppercase text-[#B7791F]">
                        Secure access confirmed
                    </p>

                    <h3 class="mt-3 font-serif text-2xl font-bold text-slate-950">
                        {{ __("You're logged in!") }}
                    </h3>

                    <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-600">
                        Use this area for firm administration and authenticated account workflows.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
