@once
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const close = (drawer) => {
                drawer.classList.add('hidden');
                drawer.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');
            };

            document.querySelectorAll('[data-open-drawer]').forEach((trigger) => {
                trigger.addEventListener('click', () => {
                    const drawer = document.getElementById(trigger.dataset.openDrawer);
                    if (!drawer) return;
                    drawer.classList.remove('hidden');
                    drawer.setAttribute('aria-hidden', 'false');
                    document.body.classList.add('overflow-hidden');
                    const pagePreview = drawer.querySelector('[data-page-preview-src]');
                    if (pagePreview && pagePreview.src === 'about:blank') {
                        pagePreview.src = pagePreview.dataset.pagePreviewSrc;
                    }
                    drawer.querySelector('input:not([type="hidden"]), textarea, select')?.focus();
                });
            });

            document.querySelectorAll('[data-admin-drawer]').forEach((drawer) => {
                drawer.querySelectorAll('[data-close-drawer]').forEach((trigger) => {
                    trigger.addEventListener('click', () => close(drawer));
                });
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    document.querySelectorAll('[data-admin-drawer]:not(.hidden)').forEach(close);
                }
            });
        });
    </script>
@endonce
