<footer class="bg-[#0F2486] text-white">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 py-16 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
        <div class="lg:col-span-1">
            <img src="{{ asset('images/brand/orina-law-logo.png') }}" alt="Orina Law P.C."
                class="h-16 w-auto rounded-md bg-white object-contain p-2">

            <p class="mt-6 text-sm leading-7 text-blue-100">
                Immigration representation for individuals and families,
                and attorney-led privacy and compliance counsel for
                businesses.
            </p>
        </div>

        <div>
            <h2 class="text-sm font-bold uppercase tracking-wider">
                Practices
            </h2>

            <ul class="mt-5 space-y-3 text-sm text-blue-100">
                <li>
                    <a href="{{ route('immigration.index') }}" class="hover:text-white">
                        Immigration Law
                    </a>
                </li>

                <li>
                    <a href="{{ route('privacy-compliance.index') }}" class="hover:text-white">
                        Privacy & Compliance
                    </a>
                </li>

                <li>
                    <a href="{{ route('subscriptions') }}" class="hover:text-white">
                        Subscription Plans
                    </a>
                </li>
            </ul>
        </div>

        <div>
            <h2 class="text-sm font-bold uppercase tracking-wider">
                Firm
            </h2>

            <ul class="mt-5 space-y-3 text-sm text-blue-100">
                <li>
                    <a href="{{ route('about') }}" class="hover:text-white">
                        About
                    </a>
                </li>

                <li>
                    <a href="{{ route('resources') }}" class="hover:text-white">
                        Resources
                    </a>
                </li>

                <li>
                    <a href="{{ route('login') }}" class="hover:text-white">
                        Administration
                    </a>
                </li>
            </ul>
        </div>

        <div>
            <h2 class="text-sm font-bold uppercase tracking-wider">
                Boston Office
            </h2>

            <address class="mt-5 not-italic text-sm leading-7 text-blue-100">
                75 State Street, Suite 100<br>
                Boston, MA 02109
            </address>

            <div class="mt-5 space-y-2 text-sm text-blue-100">
                <a href="tel:+16177819054" class="block hover:text-white">
                    +1 (617) 781-9054
                </a>

                <a href="mailto:info@orinalaw.com" class="block hover:text-white">
                    info@orinalaw.com
                </a>
            </div>
        </div>
    </div>

    <div class="border-t border-white/15">
        <div
            class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-6 text-xs text-blue-100 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <p>
                &copy; {{ now()->year }} Orina Law P.C. All rights reserved.
            </p>

            <div class="flex flex-wrap gap-5">
                <a href="#" class="hover:text-white">
                    Privacy Notice
                </a>

                <a href="#" class="hover:text-white">
                    Website Disclaimer
                </a>

                <a href="#" class="hover:text-white">
                    Accessibility
                </a>
            </div>
        </div>
    </div>
</footer>
