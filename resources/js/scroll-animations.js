/*
|--------------------------------------------------------------------------
| Scroll reveal animations (IntersectionObserver + CSS)
|--------------------------------------------------------------------------
| - Elements outside the viewport are hidden by JS (.reveal-item) right before
|   observing, ensuring content remains visible if JS fails.
| - Elements already inside the viewport at load are revealed immediately
|   (no flicker).
| - Auto-selects targets across pages: headings, paragraphs, images, figures,
|   card-like blocks in grids, CTA links/buttons, and footer columns.
| - Automatically skips navbar, hero slider & content, and marquee strips.
| - Applies 100ms stagger for siblings in grids/rows.
| - Respects prefers-reduced-motion, protects Khmer typography from splitting,
|   prevents horizontal scrollbars, and re-initialises on dynamic updates.
|
*/

const SKIP_SELECTOR = [
    'header',
    '[data-navbar]',
    '.navbar-glass',
    '.nav-desktop',
    '#mobile-menu',
    '[data-hero]',
    '[data-hero] *',
    '.hero-screen',
    '.hero-screen *',
    '[data-hero-slide]',
    '[data-hero-slide] *',
    '[data-preloader]',
    '[data-preloader] *',
    '.marquee',
    '.marquee *',
    '[data-no-reveal]',
    '[data-no-reveal] *',
    '[data-scroll-progress]',
].join(', ');

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
const supportsObserver = typeof window !== 'undefined' && 'IntersectionObserver' in window;

let observer = null;
let mutationObserver = null;
let scheduled = false;

/**
 * Check whether an element is currently inside the visible viewport.
 */
function isInViewport(el) {
    if (! el || typeof el.getBoundingClientRect !== 'function') {
        return false;
    }

    const rect = el.getBoundingClientRect();
    const vh = window.innerHeight || document.documentElement.clientHeight;
    const vw = window.innerWidth || document.documentElement.clientWidth;

    return (
        rect.top < vh * 0.95 &&
        rect.bottom > 0 &&
        rect.left < vw &&
        rect.right > 0 &&
        (rect.width > 0 || rect.height > 0)
    );
}

/**
 * Reveal an element into view.
 */
function markVisible(el) {
    el.classList.add('is-visible');
    observer?.unobserve(el);
}

/**
 * Prepare an element for scroll reveal.
 * JS adds the hidden state (.reveal-item) right before observing if outside viewport.
 */
function prepareElement(el, delay = 0) {
    if (! el || el.dataset.revealBound === '1') {
        return false;
    }

    // Skip if matches or is inside an ignored container
    if (el.matches(SKIP_SELECTOR) || el.closest(SKIP_SELECTOR)) {
        return false;
    }

    el.dataset.revealBound = '1';

    // Reduced motion or no IntersectionObserver support: reveal immediately
    if (reducedMotion.matches || ! supportsObserver) {
        el.classList.add('is-visible');
        return false;
    }

    // Apply animation timings
    const duration = el.dataset.revealDuration || '700';
    el.style.setProperty('--reveal-duration', `${duration}ms`);

    const explicitDelay = el.dataset.revealDelay;
    const computedDelay = explicitDelay !== undefined ? Number(explicitDelay) : delay;
    if (computedDelay > 0) {
        el.style.setProperty('--reveal-delay', `${computedDelay}ms`);
    }

    // Elements already in viewport at load: reveal immediately with NO flicker
    if (isInViewport(el)) {
        el.classList.add('is-visible');
        return 'in-viewport';
    }

    // Elements outside viewport: add hidden class and observe
    el.classList.add('reveal-item');
    observer.observe(el);
    return 'observed';
}

/**
 * Find candidate elements to animate without needing manual markup on each tag.
 */
function queryRevealCandidates() {
    const candidates = new Set();

    // 1. Explicitly marked elements
    document.querySelectorAll('[data-reveal], [data-reveal-image]').forEach((el) => {
        candidates.add(el);
    });

    // 2. Direct children of container grids/staggers (e.g. 3 business cards, projects, news, footer)
    document.querySelectorAll('[data-stagger], [data-reveal-stagger], main .grid, main [class*="grid-cols-"], footer .grid').forEach((grid) => {
        if (grid.matches(SKIP_SELECTOR) || grid.closest(SKIP_SELECTOR)) {
            return;
        }

        const items = [...grid.children].filter((child) => ! child.matches(SKIP_SELECTOR) && ! child.closest(SKIP_SELECTOR));
        items.forEach((item, index) => {
            // Apply 100ms stagger for siblings in the same row/grid
            if (! item.dataset.revealDelay && ! item.hasAttribute('data-reveal-delay')) {
                const staggerDelay = (index % 6) * 100;
                item.dataset.computedStagger = String(staggerDelay);
            }
            candidates.add(item);
        });
    });

    // 3. Headings across main content (h1-h4)
    document.querySelectorAll('main h1, main h2, main h3, main h4').forEach((heading) => {
        candidates.add(heading);
    });

    // 4. Content paragraphs, images, figures, pictures
    document.querySelectorAll('main p, main img, main picture, main figure').forEach((el) => {
        candidates.add(el);
    });

    // 5. Standalone CTA buttons and action links
    document.querySelectorAll('main button:not([type="hidden"]), main a.hero-cta, main a[class*="rounded-full"][href], main a[class*="btn"]').forEach((el) => {
        candidates.add(el);
    });

    // 6. Direct children of main sections when they are distinct content blocks
    document.querySelectorAll('main > section > *:not(.shell)').forEach((el) => {
        candidates.add(el);
    });

    // 7. Footer columns
    document.querySelectorAll('footer .grid > div, footer .grid > nav').forEach((col) => {
        candidates.add(col);
    });

    // Filter out candidates that are inside another already-targeted card/element,
    // to avoid nested transforms and double animations on children of cards.
    const filtered = [];
    const candidateArray = Array.from(candidates);

    for (const el of candidateArray) {
        if (el.matches(SKIP_SELECTOR) || el.closest(SKIP_SELECTOR)) {
            continue;
        }

        // Check if an ancestor (closer than main/footer/body) is also a target card
        let hasParentTarget = false;
        let parent = el.parentElement;

        while (parent && parent !== document.body && parent.tagName !== 'MAIN' && parent.tagName !== 'FOOTER' && parent.tagName !== 'SECTION') {
            if (candidates.has(parent)) {
                hasParentTarget = true;
                break;
            }
            parent = parent.parentElement;
        }

        if (! hasParentTarget) {
            filtered.push(el);
        }
    }

    return filtered;
}

/**
 * Initialize scroll reveal observer and bind targets.
 */
export function initScrollAnimations() {
    if (! supportsObserver) {
        return;
    }

    if (! observer) {
        observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        markVisible(entry.target);
                    }
                });
            },
            { threshold: 0.1, rootMargin: '0px 0px -6% 0px' },
        );
    }

    const targets = queryRevealCandidates();
    let totalRegistered = 0;
    let inViewportCount = 0;
    let observedCount = 0;

    targets.forEach((el) => {
        const staggerDelay = el.dataset.computedStagger ? Number(el.dataset.computedStagger) : 0;
        const result = prepareElement(el, staggerDelay);

        if (result) {
            totalRegistered++;
            if (result === 'in-viewport') {
                inViewportCount++;
            } else if (result === 'observed') {
                observedCount++;
            }
        }
    });

    // Temporary confirmation log — remove once verified in DevTools!
    console.log(`[ScrollAnimations] Registered ${totalRegistered} reveal targets (${inViewportCount} revealed immediately in viewport, ${observedCount} scheduled for scroll reveal).`);
}

/**
 * Scroll progress bar at top of page.
 */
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

/**
 * Watch for dynamic content or language switch updates to re-initialise.
 */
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

    // Custom events for explicit re-initialisation
    window.addEventListener('locale:changed', () => initScrollAnimations());
    window.addEventListener('content:updated', () => initScrollAnimations());
    window.addEventListener('preloader:done', () => initScrollAnimations());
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
