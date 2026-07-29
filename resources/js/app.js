

import Alpine from 'alpinejs';
import { dom, library } from '@fortawesome/fontawesome-svg-core';
import {
    faArrowRight,
    faEnvelope,
    faLocationDot,
    faPhone,
    faScaleBalanced,
    faShieldHalved,
} from '@fortawesome/free-solid-svg-icons';

library.add(faArrowRight, faEnvelope, faLocationDot, faPhone, faScaleBalanced, faShieldHalved);
dom.watch();

window.Alpine = Alpine;

Alpine.start();

const initializeHeroCarousels = () => {
    document.querySelectorAll('[data-hero-carousel]').forEach((carousel) => {
        const track = carousel.querySelector('[data-hero-track]');
        const slides = [...carousel.querySelectorAll('[data-hero-slide]')];
        const previous = carousel.querySelector('[data-hero-previous]');
        const next = carousel.querySelector('[data-hero-next]');
        const dotsContainer = carousel.querySelector('[data-hero-dots]');
        let activeIndex = 0;
        let autoplayTimer;
        let paused = false;

        const update = () => {
            slides.forEach((slide, index) => {
                const hidden = index !== activeIndex;
                slide.setAttribute('aria-hidden', hidden ? 'true' : 'false');
                slide.inert = hidden;
                slide.classList.toggle('is-active', !hidden);
            });
            [...dotsContainer.children].forEach((dot, index) => {
                const selected = index === activeIndex;
                dot.setAttribute('aria-current', selected ? 'true' : 'false');
                dot.classList.toggle('w-7', selected);
                dot.classList.toggle('bg-[#D6A23A]', selected);
                dot.classList.toggle('w-2.5', !selected);
                dot.classList.toggle('bg-white/45', !selected);
            });
        };

        const goTo = (index) => {
            activeIndex = (index + slides.length) % slides.length;
            update();
        };

        const stopAutoplay = () => window.clearInterval(autoplayTimer);
        const startAutoplay = () => {
            stopAutoplay();
            if (paused || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            autoplayTimer = window.setInterval(() => goTo(activeIndex + 1), 6500);
        };
        const pause = () => {
            paused = true;
            stopAutoplay();
        };
        const resume = () => {
            paused = false;
            startAutoplay();
        };

        slides.forEach((_, index) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'h-2.5 rounded-full transition-all duration-300';
            dot.setAttribute('aria-label', `Show featured service ${index + 1}`);
            dot.addEventListener('click', () => {
                goTo(index);
                startAutoplay();
            });
            dotsContainer.append(dot);
        });

        previous.addEventListener('click', () => {
            goTo(activeIndex - 1);
            startAutoplay();
        });
        next.addEventListener('click', () => {
            goTo(activeIndex + 1);
            startAutoplay();
        });
        carousel.addEventListener('mouseenter', pause);
        carousel.addEventListener('mouseleave', resume);
        carousel.addEventListener('focusin', pause);
        carousel.addEventListener('focusout', (event) => {
            if (!carousel.contains(event.relatedTarget)) resume();
        });

        let touchStart = 0;
        carousel.addEventListener('touchstart', (event) => {
            touchStart = event.touches[0].clientX;
            pause();
        }, { passive: true });
        carousel.addEventListener('touchend', (event) => {
            const distance = touchStart - event.changedTouches[0].clientX;
            if (Math.abs(distance) > 50) goTo(activeIndex + (distance > 0 ? 1 : -1));
            resume();
        }, { passive: true });

        update();
        startAutoplay();
    });
};

initializeHeroCarousels();

const initializeServiceCarousels = () => {
    document.querySelectorAll('[data-service-carousel]').forEach((carousel) => {
        const track = carousel.querySelector('[data-carousel-track]');
        const previous = carousel.querySelector('[data-carousel-previous]');
        const next = carousel.querySelector('[data-carousel-next]');
        const dotsContainer = carousel.querySelector('[data-carousel-dots]');
        const slides = [...track.children];
        let activeIndex = 0;
        let maximumIndex = 0;
        let autoplayTimer;
        let autoplayPaused = false;

        const slideStep = () => {
            if (slides.length < 2) return track.clientWidth;
            return slides[1].offsetLeft - slides[0].offsetLeft;
        };

        const calculateMaximumIndex = () => {
            const step = slideStep();
            const visibleSlides = Math.max(1, Math.round(track.clientWidth / step));
            maximumIndex = Math.max(0, slides.length - visibleSlides);
            activeIndex = Math.min(activeIndex, maximumIndex);
        };

        const updateControls = () => {
            previous.disabled = activeIndex === 0;
            next.disabled = activeIndex === maximumIndex;
            [...dotsContainer.children].forEach((dot, index) => {
                const selected = index === activeIndex;
                dot.setAttribute('aria-current', selected ? 'true' : 'false');
                dot.classList.toggle('w-7', selected);
                dot.classList.toggle('bg-[#0F2486]', selected);
                dot.classList.toggle('w-2.5', !selected);
                dot.classList.toggle('bg-slate-300', !selected);
            });
        };

        const goTo = (index, behavior = 'smooth') => {
            activeIndex = Math.max(0, Math.min(index, maximumIndex));
            track.scrollTo({ left: activeIndex * slideStep(), behavior });
            updateControls();
        };

        const stopAutoplay = () => {
            window.clearInterval(autoplayTimer);
        };

        const startAutoplay = () => {
            stopAutoplay();
            if (autoplayPaused || maximumIndex === 0 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            autoplayTimer = window.setInterval(() => {
                goTo(activeIndex >= maximumIndex ? 0 : activeIndex + 1);
            }, 4500);
        };

        const pauseAutoplay = () => {
            autoplayPaused = true;
            stopAutoplay();
        };

        const resumeAutoplay = () => {
            autoplayPaused = false;
            startAutoplay();
        };

        const renderDots = () => {
            dotsContainer.replaceChildren();
            for (let index = 0; index <= maximumIndex; index += 1) {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'h-2.5 rounded-full transition-all duration-300';
                dot.setAttribute('aria-label', `Show service slide ${index + 1}`);
                dot.addEventListener('click', () => goTo(index));
                dotsContainer.append(dot);
            }
            updateControls();
        };

        let scrollTimer;
        track.addEventListener('scroll', () => {
            window.clearTimeout(scrollTimer);
            scrollTimer = window.setTimeout(() => {
                activeIndex = Math.max(0, Math.min(Math.round(track.scrollLeft / slideStep()), maximumIndex));
                updateControls();
            }, 80);
        }, { passive: true });

        previous.addEventListener('click', () => {
            goTo(activeIndex - 1);
            startAutoplay();
        });
        next.addEventListener('click', () => {
            goTo(activeIndex + 1);
            startAutoplay();
        });
        track.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') goTo(activeIndex - 1);
            if (event.key === 'ArrowRight') goTo(activeIndex + 1);
        });
        carousel.addEventListener('mouseenter', pauseAutoplay);
        carousel.addEventListener('mouseleave', resumeAutoplay);
        carousel.addEventListener('focusin', pauseAutoplay);
        carousel.addEventListener('focusout', (event) => {
            if (!carousel.contains(event.relatedTarget)) resumeAutoplay();
        });
        track.addEventListener('pointerdown', pauseAutoplay);
        track.addEventListener('pointerup', () => {
            autoplayPaused = false;
            startAutoplay();
        });

        const resizeObserver = new ResizeObserver(() => {
            const previousMaximum = maximumIndex;
            calculateMaximumIndex();
            if (previousMaximum !== maximumIndex || dotsContainer.children.length === 0) renderDots();
            goTo(activeIndex, 'auto');
            startAutoplay();
        });
        resizeObserver.observe(track);
    });
};

initializeServiceCarousels();

const initializeConsultationEditors = async () => {
    const editors = [...document.querySelectorAll('[data-quill-editor]')];
    if (!editors.length) return;

    const [{ default: Quill }] = await Promise.all([
        import('quill'),
        import('quill/dist/quill.snow.css'),
    ]);

    editors.forEach((editor) => {
        if (editor.dataset.initialized === 'true') {
            return;
        }

        const input = document.getElementById(editor.dataset.input);
        const richContent = editor.dataset.quillMode === 'content';
        const toolbarOptions = richContent ? [
            [{ header: [2, 3, false] }],
            ['bold', 'italic', 'underline'],
            [{ list: 'ordered' }, { list: 'bullet' }],
            ['blockquote', 'link', 'image'],
            ['clean'],
        ] : [
            ['bold', 'italic', 'underline'],
            [{ list: 'ordered' }, { list: 'bullet' }],
            ['blockquote', 'link'],
            ['clean'],
        ];
        const quill = new Quill(editor, {
            theme: 'snow',
            placeholder: richContent ? 'Write and format the page content…' : 'Provide a general, non-confidential summary of the matter...',
            modules: {
                toolbar: toolbarOptions,
            },
        });

        if (richContent) {
            quill.getModule('toolbar').addHandler('image', () => {
                const uploadUrl = document.querySelector('meta[name="inline-image-upload-url"]')?.content;
                if (!uploadUrl) return;

                const picker = document.createElement('input');
                picker.type = 'file';
                picker.accept = 'image/jpeg,image/png,image/webp';
                picker.addEventListener('change', async () => {
                    const [file] = picker.files;
                    if (!file) return;

                    const formData = new FormData();
                    formData.append('image', file);

                    try {
                        const response = await fetch(uploadUrl, {
                            method: 'POST',
                            headers: {
                                Accept: 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                            },
                            body: formData,
                        });
                        const payload = await response.json();

                        if (!response.ok || !payload.url) {
                            throw new Error(payload.message || 'Image upload failed.');
                        }

                        const range = quill.getSelection(true);
                        quill.insertEmbed(range.index, 'image', payload.url, 'user');
                        quill.setSelection(range.index + 1, 0, 'silent');
                    } catch (error) {
                        window.alert(error.message || 'The image could not be uploaded.');
                    }
                }, { once: true });
                picker.click();
            });
        }

        if (input.value) {
            quill.clipboard.dangerouslyPasteHTML(input.value);
        }

        quill.on('text-change', () => {
            input.value = quill.getText().trim() === '' ? '' : quill.root.innerHTML;
            input.dispatchEvent(new Event('input', { bubbles: true }));
        });

        editor.closest('form')?.addEventListener('submit', () => {
            input.value = quill.getText().trim() === '' ? '' : quill.root.innerHTML;
        });

        editor.dataset.initialized = 'true';
    });
};

const initializePagePreviews = () => {
    document.querySelectorAll('[data-page-editor]').forEach((editor) => {
        const title = editor.querySelector('[data-page-title]');
        const eyebrow = editor.querySelector('[data-page-eyebrow]');
        const summary = editor.querySelector('[data-page-summary]');
        const content = editor.querySelector('input[name="content"]');
        const imageInput = editor.querySelector('[data-page-image]');
        const titlePreview = editor.querySelector('[data-preview-title]');
        const eyebrowPreview = editor.querySelector('[data-preview-eyebrow]');
        const summaryPreview = editor.querySelector('[data-preview-summary]');
        const contentPreview = editor.querySelector('[data-preview-content]');
        const imagePreview = editor.querySelector('[data-preview-image]');

        const syncText = (input, preview, fallback) => {
            if (!input || !preview) return;
            const update = () => {
                preview.textContent = input.value.trim() || fallback;
            };
            input.addEventListener('input', update);
            update();
        };

        syncText(title, titlePreview, 'Page title');
        syncText(eyebrow, eyebrowPreview, 'Page category');
        syncText(summary, summaryPreview, 'The page introduction will appear here.');

        if (content && contentPreview) {
            const updateContent = () => {
                contentPreview.innerHTML = content.value.trim()
                    || '<p>Your formatted page content will appear here as you edit.</p>';
            };
            content.addEventListener('input', updateContent);
            updateContent();
        }

        if (imageInput && imagePreview) {
            let previewUrl;
            imageInput.addEventListener('change', () => {
                const [file] = imageInput.files;
                if (!file) return;
                if (previewUrl) URL.revokeObjectURL(previewUrl);
                previewUrl = URL.createObjectURL(file);
                imagePreview.src = previewUrl;
            });
        }
    });
};

const initializeFeaturedImagePreviews = () => {
    document.querySelectorAll('[data-featured-image-input]').forEach((input) => {
        const preview = input.closest('label')?.querySelector('[data-featured-image-preview]');
        if (!preview) return;

        let previewUrl;
        input.addEventListener('change', () => {
            const [file] = input.files;
            if (!file) return;
            if (previewUrl) URL.revokeObjectURL(previewUrl);
            previewUrl = URL.createObjectURL(file);
            preview.src = previewUrl;
            preview.classList.remove('hidden');
        });
    });
};

const initializeAdminForms = () => {
    document.querySelectorAll('[data-slug-source]').forEach((source) => {
        const preview = document.getElementById(source.dataset.slugSource);
        if (!preview) return;

        const update = () => {
            preview.textContent = source.value
                .toLowerCase()
                .trim()
                .replace(/['’]/g, '')
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-|-$/g, '') || 'generated-from-title';
        };

        source.addEventListener('input', update);
        update();
    });

    document.querySelectorAll('[data-category-select]').forEach((select) => {
        const other = document.getElementById(select.dataset.categorySelect);
        if (!other) return;

        const update = () => other.classList.toggle('hidden', select.value !== 'Other');
        select.addEventListener('change', update);
        update();
    });
};

const initializePasswordToggles = () => {
    document.querySelectorAll('input[type="password"]').forEach((input) => {
        if (input.dataset.passwordToggleInitialized === 'true') return;

        const wrapper = document.createElement('div');
        wrapper.className = 'password-input-wrap';
        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(input);

        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'password-visibility-toggle';
        toggle.setAttribute('aria-label', 'Show password');
        toggle.setAttribute('aria-pressed', 'false');
        toggle.innerHTML = '<span aria-hidden="true">◉</span>';
        toggle.addEventListener('click', () => {
            const showing = input.type === 'text';
            input.type = showing ? 'password' : 'text';
            toggle.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
            toggle.setAttribute('aria-pressed', String(!showing));
            toggle.innerHTML = showing
                ? '<span aria-hidden="true">◉</span>'
                : '<span aria-hidden="true">—</span>';
        });

        wrapper.appendChild(toggle);
        input.dataset.passwordToggleInitialized = 'true';
    });
};

const initializeBackToTop = () => {
    const control = document.querySelector('[data-back-to-top]');
    if (!control) return;

    const update = () => {
        const visible = window.scrollY > 500;
        control.classList.toggle('pointer-events-none', !visible);
        control.classList.toggle('opacity-0', !visible);
        control.classList.toggle('translate-y-3', !visible);
    };

    window.addEventListener('scroll', update, { passive: true });
    update();
};

const initializeResourceSearch = () => {
    const form = document.querySelector('[data-resource-search]');
    const results = document.querySelector('[data-resource-results]');
    const searchInput = form?.querySelector('[data-resource-search-input]');
    const category = form?.querySelector('[data-resource-category]');
    const status = form?.querySelector('[data-resource-search-status]');
    if (!form || !results || !searchInput || !category) return;

    let debounceTimer;
    let requestController;

    const searchUrl = () => {
        const url = new URL(form.action, window.location.origin);
        const query = searchInput.value.trim();
        if (query) url.searchParams.set('q', query);
        if (category.value) url.searchParams.set('category', category.value);
        return url;
    };

    const loadResults = async (url, { updateHistory = true, scrollToResults = false } = {}) => {
        requestController?.abort();
        requestController = new AbortController();
        results.setAttribute('aria-busy', 'true');
        if (status) status.textContent = 'Loading resource results.';

        try {
            const response = await fetch(url, {
                headers: {
                    Accept: 'text/html',
                    'X-Resource-Search': '1',
                },
                signal: requestController.signal,
            });
            if (!response.ok) throw new Error('Search request failed.');

            results.innerHTML = await response.text();
            revealElements(results);
            if (updateHistory) window.history.pushState({}, '', url);
            if (status) status.textContent = 'Resource results updated.';
            if (scrollToResults) results.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } catch (error) {
            if (error.name !== 'AbortError' && status) {
                status.textContent = 'Results could not be updated. Submit the form to try again.';
            }
        } finally {
            results.removeAttribute('aria-busy');
        }
    };

    const runSearch = () => loadResults(searchUrl());

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        clearTimeout(debounceTimer);
        runSearch();
    });
    searchInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = window.setTimeout(runSearch, 250);
    });
    category.addEventListener('change', () => {
        clearTimeout(debounceTimer);
        runSearch();
    });
    results.addEventListener('click', (event) => {
        const link = event.target.closest('[data-resource-pagination] a');
        if (!link) return;
        event.preventDefault();
        loadResults(new URL(link.href), { scrollToResults: true });
    });
    window.addEventListener('popstate', () => {
        const url = new URL(window.location.href);
        searchInput.value = url.searchParams.get('q') || '';
        category.value = url.searchParams.get('category') || '';
        loadResults(url, { updateHistory: false });
    });
};

const initializePwa = () => {
    if (!('serviceWorker' in navigator)) return;
    if (window.location.protocol !== 'https:' && window.location.hostname !== 'localhost' && window.location.hostname !== '127.0.0.1') return;

    const register = () => {
        navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(() => {
            // The site remains fully functional if service-worker registration is unavailable.
        });
    };

    if (document.readyState === 'complete') {
        register();
    } else {
        window.addEventListener('load', register, { once: true });
    }
};

const revealElements = (root = document) => {
    const elements = [...root.querySelectorAll([
        'main section > div[class*="mx-auto"]',
        'main .orina-card-hover',
        'main [data-scroll-reveal]',
        '.orina-card-hover',
        '[data-scroll-reveal]',
    ].join(','))]
        .filter((element) => element.dataset.scrollRevealInitialized !== 'true');

    if (!elements.length) {
        return;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
        elements.forEach((element) => element.classList.add('is-visible'));
        return;
    }

    elements.forEach((element) => {
        const rect = element.getBoundingClientRect();
        element.dataset.scrollRevealInitialized = 'true';
        element.style.setProperty('--reveal-y', rect.top < 0 ? '-14px' : '14px');
        element.classList.add('orina-reveal');
        if (rect.bottom > 0 && rect.top < window.innerHeight) {
            element.classList.add('is-visible');
        }
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
            } else {
                entry.target.style.setProperty(
                    '--reveal-y',
                    entry.boundingClientRect.top < 0 ? '-14px' : '14px'
                );
                entry.target.classList.remove('is-visible');
            }
        });
    }, {
        rootMargin: '-3% 0px -5% 0px',
        threshold: 0.03,
    });

    elements.forEach((element) => observer.observe(element));
};

const initializeDashboardCharts = async () => {
    const activityCanvas = document.querySelector('[data-consultation-chart]');
    const practiceCanvas = document.querySelector('[data-practice-chart]');
    if (!activityCanvas && !practiceCanvas) return;

    const { default: Chart } = await import('chart.js/auto');

    if (activityCanvas) {
        new Chart(activityCanvas, {
            type: 'line',
            data: {
                labels: JSON.parse(activityCanvas.dataset.labels),
                datasets: [{
                    label: 'Consultations',
                    data: JSON.parse(activityCanvas.dataset.values),
                    borderColor: '#0F2486',
                    backgroundColor: 'rgba(120, 151, 220, 0.22)',
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#B7791F',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { intersect: false, mode: 'index' },
                plugins: {
                    legend: { display: false },
                    tooltip: { displayColors: false },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: 'rgba(148, 163, 184, 0.18)' },
                    },
                    x: { grid: { display: false } },
                },
            },
        });
    }

    if (practiceCanvas) {
        const compactPracticeChart = window.matchMedia('(max-width: 479px)').matches;

        new Chart(practiceCanvas, {
            type: 'doughnut',
            data: {
                labels: JSON.parse(practiceCanvas.dataset.labels),
                datasets: [{
                    data: JSON.parse(practiceCanvas.dataset.values),
                    backgroundColor: ['#D6A23A', '#7897DC'],
                    borderColor: '#0F2486',
                    borderWidth: 4,
                    hoverOffset: 6,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: compactPracticeChart ? '62%' : '68%',
                layout: {
                    padding: compactPracticeChart ? 0 : 4,
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#ffffff',
                            boxWidth: compactPracticeChart ? 10 : 12,
                            boxHeight: compactPracticeChart ? 10 : 12,
                            font: {
                                size: compactPracticeChart ? 11 : 12,
                            },
                            padding: compactPracticeChart ? 10 : 18,
                            usePointStyle: true,
                            pointStyle: 'circle',
                        },
                    },
                },
            },
        });
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        revealElements();
        initializeConsultationEditors();
        initializePagePreviews();
        initializeFeaturedImagePreviews();
        initializeDashboardCharts();
        initializeAdminForms();
        initializePasswordToggles();
        initializeBackToTop();
        initializeResourceSearch();
        initializePwa();
    });
} else {
    revealElements();
    initializeConsultationEditors();
    initializePagePreviews();
    initializeFeaturedImagePreviews();
    initializeDashboardCharts();
    initializeAdminForms();
    initializePasswordToggles();
    initializeBackToTop();
    initializeResourceSearch();
    initializePwa();
}
