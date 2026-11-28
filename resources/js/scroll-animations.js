/*
|--------------------------------------------------------------------------
| Scroll animations (vanilla IntersectionObserver + CSS)
|--------------------------------------------------------------------------
| Opt in with:
|   data-reveal="fade-up | fade-in | fade-left | fade-right | zoom-in"
|   data-reveal-delay="100"   (ms)
|   data-reveal-duration="700" (ms)
|   data-reveal-stagger on a parent -> children reveal 100ms apart
|
| The hero slider is never touched. Content stays visible without JS (the
| hidden initial state only applies under the `js` class on <html>).
*/
const REVEAL_SELECTOR = '[data-reveal], [data-reveal-image], [data-reveal-stagger], [data-stagger]';
const STAGGER_ATTRS = ['data-reveal-stagger', 'data-stagger'];
const AUTO_SELECTOR = 'main h1, main h2, main h3, main p, main img, main article, main figure';
const SKIP_SELECTOR = '[data-hero], [data-no-reveal], [data-preloader], header, footer, [data-reveal], [data-reveal-image], [data-reveal-stagger], [data-stagger]';

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
const supportsObserver = 'IntersectionObserver' in window;

let observer = null;
let mutationObserver = null;
let scheduled = false;

const isStagger = (el) => STAGGER_ATTRS.some((attr) => el.hasAttribute(attr));

function markVisible(el) {
    el.classList.add('is-visible');
    observer?.unobserve(el);
}

function prepare(el, delay) {
    if (el.dataset.revealBound === '1') {
        return;
    }

    el.dataset.revealBound = '1';

    if (! el.dataset.reveal) {
        el.dataset.reveal = el.hasAttribute('data-reveal-image') ? 'zoom-in' : 'fade-up';
    }

    if (delay) {
        el.style.setProperty('--reveal-delay', `${delay}ms`);
    }

    if (el.dataset.revealDelay) {
        el.style.setProperty('--reveal-delay', `${el.dataset.revealDelay}ms`);
    }

    if (el.dataset.revealDuration) {
        el.style.setProperty('--reveal-duration', `${el.dataset.revealDuration}ms`);
    }

    if (reducedMotion.matches || ! supportsObserver) {
        el.classList.add('is-visible');

        return;
    }

    observer.observe(el);
}

function prepareStagger(parent) {
    if (parent.dataset.staggerBound === '1') {
        return;
    }

    parent.dataset.staggerBound = '1';

    const children = [...parent.children].filter((child) => ! child.hasAttribute('data-no-reveal'));

    children.forEach((child, index) => {
        if (child.dataset.revealBound === '1' || child.hasAttribute('data-reveal') || child.hasAttribute('data-reveal-image')) {
            return;
        }

        prepare(child, index * 100);
    });
}

function autoReveal() {
    document.querySelectorAll(AUTO_SELECTOR).forEach((el) => {
        if (el.dataset.revealBound === '1' || el.closest(SKIP_SELECTOR)) {
            return;
        }

        prepare(el, 0);
    });
}

export function initScrollAnimations() {
    if (! observer && supportsObserver) {
        observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        markVisible(entry.target);
                    }
                });
            },
            { threshold: 0.15, rootMargin: '0px 0px -8% 0px' },
        );
    }

    document.querySelectorAll(REVEAL_SELECTOR).forEach((el) => {
        if (isStagger(el)) {
            prepareStagger(el);
        } else {
            prepare(el, 0);
        }
    });

    autoReveal();
}

function initScrollProgress() {
    const bar = document.querySelector('[data-scroll-progress]');

    if (! bar) {
        return;
    }

    let ticking = false;

    const update = () => {
        const max = document.documentElement.scrollHeight - window.innerHeight;
        const progress = max > 0 ? Math.min(1, Math.max(0, window.scrollY / max)) : 0;

        bar.style.transform = `scaleX(${progress})`;
        ticking = false;
    };

    window.addEventListener('scroll', () => {
        if (! ticking) {
            ticking = true;
            window.requestAnimationFrame(update);
        }
    }, { passive: true });

    window.addEventListener('resize', update, { passive: true });
    update();
}

function watchDynamicContent() {
    if (! supportsObserver || ! document.body) {
        return;
    }

    mutationObserver = new MutationObserver(() => {
        if (scheduled) {
            return;
        }

        scheduled = true;
        window.requestAnimationFrame(() => {
            scheduled = false;
            initScrollAnimations();
        });
    });

    mutationObserver.observe(document.body, { childList: true, subtree: true });
}

function boot() {
    initScrollAnimations();
    initScrollProgress();
    watchDynamicContent();
}

window.__scrollAnimations = { init: initScrollAnimations };

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true });
} else {
    boot();
}