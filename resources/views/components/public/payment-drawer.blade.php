@php($paymentLink = 'https://secure.lawpay.com/pages/orinalaw/operating')

<div id="payment-drawer" class="fixed inset-0 z-[100] hidden" aria-hidden="true">
    <div data-payment-close class="absolute inset-0 bg-slate-950/60"></div>

    <aside
        class="absolute right-0 top-0 flex h-full w-full max-w-lg flex-col bg-white shadow-2xl"
        role="dialog"
        aria-modal="true"
        aria-labelledby="payment-drawer-title"
    >
        <div class="border-b border-slate-200 px-6 py-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase text-[#B7791F]">Payments</p>
                    <h2 id="payment-drawer-title" class="mt-2 font-serif text-2xl font-bold text-slate-950">Pay Orina Law P.C.</h2>
                </div>
                <button type="button" data-payment-close class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:bg-slate-50" aria-label="Close payment drawer">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>

        <div class="flex flex-1 items-center px-6 py-10">
            <div class="w-full rounded-xl border border-[#D6A23A]/40 bg-[#fbfaf6] p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[#B7791F]/10 text-[#B7791F]">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M5 6h14a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Zm3 8h2" /></svg>
                </div>
                <h3 class="mt-5 font-serif text-2xl font-bold text-slate-950">Make a secure payment</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">
                    Pay consultation or legal-service fees through Orina Law P.C.’s secure LawPay page.
                </p>
                <a href="{{ $paymentLink }}" target="_blank" rel="noopener noreferrer" class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-md bg-[#B7791F] px-6 py-4 text-sm font-bold text-white transition hover:bg-[#94600F]">
                    Continue to LawPay
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5h6m0 0v6m0-6L10 14m-5-9h5M5 5v14h14v-5" /></svg>
                </a>
                <p class="mt-4 text-xs leading-5 text-slate-500">
                    You will complete your payment on LawPay’s secure website.
                </p>
            </div>
        </div>
    </aside>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const drawer = document.getElementById('payment-drawer');
        const openDrawer = () => {
            drawer.classList.remove('hidden');
            drawer.setAttribute('aria-hidden', 'false');
            document.body.classList.add('overflow-hidden');
        };
        const closeDrawer = () => {
            drawer.classList.add('hidden');
            drawer.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('overflow-hidden');
        };

        document.querySelectorAll('[data-payment-trigger]').forEach((trigger) => trigger.addEventListener('click', openDrawer));
        drawer.querySelectorAll('[data-payment-close]').forEach((trigger) => trigger.addEventListener('click', closeDrawer));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && drawer.getAttribute('aria-hidden') === 'false') closeDrawer();
        });
    });
</script>
