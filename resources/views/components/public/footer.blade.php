<footer class="relative overflow-hidden bg-[#0A1A67] text-white">
    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#0A1A67] via-[#D6A23A] to-[#0A1A67]" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-24 top-16 h-80 w-80 rounded-full bg-[#223389] opacity-40 blur-3xl" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 pb-14 pt-16 sm:px-6 lg:px-8 lg:pb-16">
        <div class="grid gap-12 lg:grid-cols-[1.3fr_0.75fr_0.75fr_1.15fr] lg:gap-10">
            <div class="max-w-sm">
                <a href="{{ route('home') }}" class="inline-block" aria-label="Orina Law P.C. home">
                    <img src="{{ asset('images/brand/orina-law-logo.min.png') }}" alt="Orina Law P.C."
                        class="h-24 w-24 object-contain sm:h-28 sm:w-28">
                </a>

                <p class="mt-6 text-sm leading-7 text-blue-100">
                    {{ $businessExperience ? 'Attorney-led privacy and compliance counsel for businesses and organizations.' : 'Immigration representation for individuals and families navigating important life decisions.' }}
                </p>

                <div class="mt-7 flex flex-wrap gap-3">
                    <button type="button" data-consultation-trigger data-practice="immigration"
                        class="inline-flex items-center gap-2 border border-white/20 bg-white/10 px-4 py-2.5 text-xs font-bold text-white transition hover:border-[#D6A23A]/70 hover:bg-white/15">
                        Immigration Consultation
                        <i class="fa-solid fa-arrow-right text-[#D6A23A]" aria-hidden="true"></i>
                    </button>
                    <button type="button" data-payment-trigger
                        class="inline-flex items-center gap-2 border border-[#D6A23A]/60 bg-transparent px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#D6A23A] hover:text-[#0A1A67]">
                        Pay Online
                        <i class="fa-solid fa-credit-card" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <nav aria-label="Footer practices">
                <h2 class="flex items-center gap-3 font-serif text-lg font-bold">
                    <i class="fa-solid fa-scale-balanced text-sm text-[#D6A23A]" aria-hidden="true"></i>
                    Practices
                </h2>
                <div class="mt-4 h-px w-10 bg-[#D6A23A]" aria-hidden="true"></div>

                <ul class="mt-6 space-y-4 text-sm text-blue-100">
                    <li><a href="{{ route('privacy-compliance.index', ['experience' => 'business']) }}" class="footer-link">Privacy, Compliance & Audit</a></li>
                    <li><a href="{{ route('privacy-compliance.data-privacy', ['experience' => 'business']) }}" class="footer-link">Data Privacy</a></li>
                    <li><a href="{{ route('immigration.index', ['experience' => 'individual']) }}" class="footer-link">Immigration Law</a></li>
                    <li><a href="{{ route('immigration.family', ['experience' => 'individual']) }}" class="footer-link">Family Immigration</a></li>
                    <li><a href="{{ route('subscriptions', ['experience' => 'business']) }}" class="footer-link">Subscription Plans</a></li>
                </ul>
            </nav>

            <nav aria-label="Footer firm links">
                <h2 class="flex items-center gap-3 font-serif text-lg font-bold">
                    <i class="fa-solid fa-shield-halved text-sm text-[#D6A23A]" aria-hidden="true"></i>
                    The Firm
                </h2>
                <div class="mt-4 h-px w-10 bg-[#D6A23A]" aria-hidden="true"></div>

                <ul class="mt-6 space-y-4 text-sm text-blue-100">
                    <li><a href="{{ route('about') }}" class="footer-link">About Orina Law</a></li>
                    <li><a href="{{ route('resources') }}" class="footer-link">Legal Resources</a></li>
                    <li><a href="{{ route('login') }}" class="footer-link">Administration</a></li>
                </ul>
            </nav>

            <div>
                <h2 class="font-serif text-lg font-bold">Boston Office</h2>
                <div class="mt-4 h-px w-10 bg-[#D6A23A]" aria-hidden="true"></div>

                <address class="mt-6 space-y-5 not-italic text-sm text-blue-100">
                    <div class="flex items-start gap-4">
                        <span class="footer-contact-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
                        <span class="leading-7">75 State Street, Suite 100<br>Boston, MA 02109</span>
                    </div>

                    <a href="tel:+16177819054" class="group flex items-center gap-4 transition hover:text-white">
                        <span class="footer-contact-icon"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                        <span>+1 (617) 781-9054</span>
                    </a>

                    <a href="mailto:info@orinalaw.com" class="group flex items-center gap-4 transition hover:text-white">
                        <span class="footer-contact-icon"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span>
                        <span>info@orinalaw.com</span>
                    </a>
                </address>

                <button type="button" data-consultation-trigger data-practice="privacy"
                    class="mt-7 inline-flex items-center gap-2 bg-[#B7791F] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#D6A23A] hover:text-[#0A1A67]">
                    Privacy, Compliance & Audit Consultation
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="relative border-t border-white/10 bg-[#07144F]">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-6 text-xs text-blue-200 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <p>&copy; {{ now()->year }} Orina Law P.C. All rights reserved.</p>

            <div class="flex flex-wrap gap-x-6 gap-y-2">
                <a href="{{ route('privacy-notice') }}" class="transition hover:text-white">Privacy Notice</a>
                <a href="{{ route('website-disclaimer') }}" class="transition hover:text-white">Website Disclaimer</a>
                <a href="{{ route('accessibility') }}" class="transition hover:text-white">Accessibility</a>
            </div>
        </div>
    </div>
</footer>
