@php
    $consultationLinks = [
        'immigration' => 'https://calendly.com/orinalaw-info/the-law-office-of-jephnei-orina-consultation',
        'privacy' => 'https://calendly.com/orinalaw-info/the-law-office-of-jephnei-orina-consultation-e-clone',
    ];
    $defaultPractice = $businessExperience ? 'privacy' : 'immigration';
@endphp

<div id="consultation-drawer" class="fixed inset-0 z-[100] hidden" aria-hidden="true">
    <div data-consultation-close class="absolute inset-0 bg-slate-950/60"></div>

    <aside
        class="absolute right-0 top-0 flex h-full w-full max-w-4xl flex-col bg-white shadow-2xl"
        role="dialog"
        aria-modal="true"
        aria-labelledby="consultation-drawer-title"
    >
        <div class="border-b border-slate-200 px-5 py-4 sm:px-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p id="consultation-drawer-eyebrow" class="text-xs font-bold uppercase text-[#B7791F]">Consultation</p>
                    <h2 id="consultation-drawer-title" class="mt-1 font-serif text-2xl font-bold text-slate-950">
                        Schedule a Consultation
                    </h2>
                </div>
                <button type="button" data-consultation-close class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50" aria-label="Close consultation drawer">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>

        <div class="flex min-h-0 flex-1 flex-col bg-slate-50">
            <iframe
                id="consultation-calendly-preview"
                src="{{ $consultationLinks[$defaultPractice] }}?embed_domain={{ request()->getHost() }}&embed_type=Inline"
                title="Calendly consultation scheduler"
                class="min-h-[38rem] w-full flex-1 border-0 bg-white"
                loading="lazy"
                allow="payment"
            ></iframe>

            <div class="flex flex-col gap-3 border-t border-slate-200 bg-white px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <p class="text-xs leading-5 text-slate-500">
                    Scheduling does not create an attorney-client relationship.
                </p>
                <a
                    id="consultation-full-site-link"
                    href="{{ $consultationLinks[$defaultPractice] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-md bg-[#0F2486] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#223389]"
                >
                    Open Full Consultation Site
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5h6m0 0v6m0-6L10 14m-5-9h5M5 5v14h14v-5" /></svg>
                </a>
            </div>
        </div>
    </aside>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const drawer = document.getElementById('consultation-drawer');
        const title = document.getElementById('consultation-drawer-title');
        const eyebrow = document.getElementById('consultation-drawer-eyebrow');
        const preview = document.getElementById('consultation-calendly-preview');
        const fullSiteLink = document.getElementById('consultation-full-site-link');
        const consultationLinks = @js($consultationLinks);
        const embedDomain = @js(request()->getHost());

        const openDrawer = (practice) => {
            const isPrivacy = practice === 'privacy';
            const consultationUrl = consultationLinks[isPrivacy ? 'privacy' : 'immigration'];
            const previewUrl = new URL(consultationUrl);
            previewUrl.searchParams.set('embed_domain', embedDomain);
            previewUrl.searchParams.set('embed_type', 'Inline');

            title.textContent = isPrivacy
                ? 'Data Privacy, Compliance & Audit Consultation'
                : 'Immigration Consultation';
            eyebrow.textContent = isPrivacy ? 'Data Privacy, Compliance & Audit' : 'Immigration Law';
            preview.title = isPrivacy
                ? 'Calendly Data Privacy, Compliance and Audit consultation scheduler'
                : 'Calendly Immigration consultation scheduler';
            preview.src = previewUrl.toString();
            fullSiteLink.href = consultationUrl;

            drawer.classList.remove('hidden');
            drawer.setAttribute('aria-hidden', 'false');
            document.body.classList.add('overflow-hidden');
        };

        const closeDrawer = () => {
            drawer.classList.add('hidden');
            drawer.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('overflow-hidden');
        };

        document.querySelectorAll('[data-consultation-trigger]').forEach((trigger) => {
            trigger.addEventListener('click', () => openDrawer(trigger.dataset.practice));
        });
        drawer.querySelectorAll('[data-consultation-close]').forEach((trigger) => trigger.addEventListener('click', closeDrawer));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && drawer.getAttribute('aria-hidden') === 'false') closeDrawer();
        });
    });
</script>
