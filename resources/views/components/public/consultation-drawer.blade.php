<div
    id="consultation-drawer"
    class="fixed inset-0 z-[100] hidden"
    aria-hidden="true"
>
    <div data-consultation-close class="absolute inset-0 bg-slate-950/60"></div>

    <aside
        class="absolute right-0 top-0 flex h-full w-full max-w-xl flex-col overflow-y-auto bg-white shadow-2xl"
        role="dialog"
        aria-modal="true"
        aria-labelledby="consultation-drawer-title"
    >
        <div class="border-b border-slate-200 px-6 py-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p id="consultation-drawer-eyebrow" class="text-xs font-bold uppercase text-[#B7791F]">
                        Consultation
                    </p>

                    <h2 id="consultation-drawer-title" class="mt-2 font-serif text-2xl font-bold text-slate-950">
                        Schedule a Consultation
                    </h2>
                </div>

                <button
                    type="button"
                    data-consultation-close
                    class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50"
                    aria-label="Close consultation drawer"
                >
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>

        <form class="grid gap-5 px-6 py-6">
            <p id="consultation-drawer-intro" class="rounded-lg border border-[#D6A23A]/35 bg-[#fbfaf6] p-4 text-sm leading-7 text-slate-600">
                Tell us how to contact you and the general nature of the matter.
            </p>

            <div class="grid gap-4 sm:grid-cols-2">
                <label class="grid gap-2 text-sm font-semibold text-slate-700">
                    Name
                    <input type="text" class="rounded-md border-slate-300 focus:border-[#0F2486] focus:ring-[#0F2486]">
                </label>

                <label class="grid gap-2 text-sm font-semibold text-slate-700">
                    Email
                    <input type="email" class="rounded-md border-slate-300 focus:border-[#0F2486] focus:ring-[#0F2486]">
                </label>

                <label class="grid gap-2 text-sm font-semibold text-slate-700">
                    Telephone
                    <input type="tel" class="rounded-md border-slate-300 focus:border-[#0F2486] focus:ring-[#0F2486]">
                </label>

                <label class="grid gap-2 text-sm font-semibold text-slate-700 privacy-only">
                    Company
                    <input type="text" class="rounded-md border-slate-300 focus:border-[#0F2486] focus:ring-[#0F2486]">
                </label>

                <label class="grid gap-2 text-sm font-semibold text-slate-700 privacy-only">
                    Job title
                    <input type="text" class="rounded-md border-slate-300 focus:border-[#0F2486] focus:ring-[#0F2486]">
                </label>

                <label class="grid gap-2 text-sm font-semibold text-slate-700 privacy-only">
                    Website
                    <input type="url" class="rounded-md border-slate-300 focus:border-[#0F2486] focus:ring-[#0F2486]">
                </label>

                <label class="grid gap-2 text-sm font-semibold text-slate-700 privacy-only">
                    Industry
                    <input type="text" class="rounded-md border-slate-300 focus:border-[#0F2486] focus:ring-[#0F2486]">
                </label>

                <label class="grid gap-2 text-sm font-semibold text-slate-700 privacy-only">
                    Number of employees
                    <input type="text" class="rounded-md border-slate-300 focus:border-[#0F2486] focus:ring-[#0F2486]">
                </label>

                <label class="grid gap-2 text-sm font-semibold text-slate-700 privacy-only sm:col-span-2">
                    States or countries of operation
                    <input type="text" class="rounded-md border-slate-300 focus:border-[#0F2486] focus:ring-[#0F2486]">
                </label>

                <label class="grid gap-2 text-sm font-semibold text-slate-700 privacy-only sm:col-span-2">
                    Type of personal or regulated information handled
                    <input type="text" class="rounded-md border-slate-300 focus:border-[#0F2486] focus:ring-[#0F2486]">
                </label>
            </div>

            <label class="grid gap-2 text-sm font-semibold text-slate-700 privacy-only">
                Preferred subscription plan
                <select class="rounded-md border-slate-300 focus:border-[#0F2486] focus:ring-[#0F2486]">
                    <option>Not sure yet</option>
                    <option>Essential</option>
                    <option>Professional</option>
                    <option>Executive</option>
                    <option>Enterprise</option>
                </select>
            </label>

            <label class="grid gap-2 text-sm font-semibold text-slate-700">
                General matter summary
                <textarea rows="5" class="rounded-md border-slate-300 focus:border-[#0F2486] focus:ring-[#0F2486]"></textarea>
            </label>

            <label class="flex gap-3 rounded-lg border border-slate-200 bg-slate-50 p-4 text-sm leading-6 text-slate-600 privacy-only">
                <input type="checkbox" class="mt-1 rounded border-slate-300 text-[#0F2486] focus:ring-[#0F2486]">
                <span>There is an active incident, investigation, or deadline.</span>
            </label>

            <p class="rounded-lg border border-[#D6A23A]/35 bg-[#fbfaf6] p-4 text-xs leading-6 text-slate-600">
                Do not submit confidential, privileged, sensitive, or time-critical information through this form. Submission does not create an attorney-client relationship.
            </p>

            <button type="button" class="inline-flex items-center justify-center rounded-md bg-[#0F2486] px-6 py-4 text-sm font-bold text-white transition hover:bg-[#223389]">
                Submit Consultation Request
            </button>
        </form>
    </aside>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const drawer = document.getElementById('consultation-drawer');
        const title = document.getElementById('consultation-drawer-title');
        const eyebrow = document.getElementById('consultation-drawer-eyebrow');
        const intro = document.getElementById('consultation-drawer-intro');
        const privacyOnlyFields = drawer.querySelectorAll('.privacy-only');

        const openDrawer = (practice) => {
            const isPrivacy = practice === 'privacy';

            drawer.classList.remove('hidden');
            drawer.setAttribute('aria-hidden', 'false');
            title.textContent = isPrivacy
                ? 'Schedule a Privacy & Compliance Consultation'
                : 'Schedule an Immigration Consultation';
            eyebrow.textContent = isPrivacy ? 'Privacy & Compliance' : 'Immigration Law';
            intro.textContent = isPrivacy
                ? 'Complete the business intake fields so the firm can review fit, conflicts, scope, and the appropriate subscription path.'
                : 'Share basic contact information and the general immigration path you need reviewed.';

            privacyOnlyFields.forEach((field) => {
                field.classList.toggle('hidden', !isPrivacy);
            });
        };

        const closeDrawer = () => {
            drawer.classList.add('hidden');
            drawer.setAttribute('aria-hidden', 'true');
        };

        document.querySelectorAll('[data-consultation-trigger]').forEach((trigger) => {
            trigger.addEventListener('click', () => openDrawer(trigger.dataset.practice));
        });

        drawer.querySelectorAll('[data-consultation-close]').forEach((trigger) => {
            trigger.addEventListener('click', closeDrawer);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeDrawer();
            }
        });
    });
</script>
