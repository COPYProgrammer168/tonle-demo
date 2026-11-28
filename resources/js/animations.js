import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

gsap.registerPlugin(ScrollTrigger);

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

let lenis = null;
let refreshTimer = null;

const refresh = () => {
    window.clearTimeout(refreshTimer);
    refreshTimer = window.setTimeout(() => ScrollTrigger.refresh(), 120);
};

const clearTransform = (element) => {
    gsap.set(element, { clearProps: 'transform' });
};

const triggerFor = (element) => ({
    trigger: element,
    start: 'top 88%',
    toggleActions: element.closest('[data-pin-scroll]')
        ? 'play none none none'
        : 'play reverse play reverse',
});

function initSmoothScroll() {
    if (prefersReducedMotion) {
        return;
    }

    lenis = new Lenis({
        lerp: 0.1,
        smoothWheel: true,
        wheelMultiplier: 1,
        touchMultiplier: 1.5,
    });

    window.lenis = lenis;
    lenis.on('scroll', ScrollTrigger.update);

    if (! window.__preloaderDone) {
        lenis.stop();
    }

    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);
}

function reveal(element) {
    const type = element.dataset.reveal || 'up';
    const from = { opacity: 0 };

    if (type === 'up') {
        from.y = 28;
    } else if (type === 'left') {
        from.x = -32;
    } else if (type === 'right') {
        from.x = 32;
    }

    gsap.fromTo(element, from, {
        opacity: 1,
        x: 0,
        y: 0,
        duration: 0.8,
        ease: 'power3.out',
        scrollTrigger: triggerFor(element),
        onComplete: () => clearTransform(element),
    });
}

function revealImage(container) {
    const image = container.querySelector('img') || container;

    const pinned = Boolean(container.closest('[data-pin-scroll]'));

    const timeline = gsap.timeline({
        scrollTrigger: {
            trigger: container,
            start: 'top 90%',
            toggleActions: pinned ? 'play none none none' : 'play reverse play reverse',
        },
    });

    timeline
        .fromTo(
            container,
            { clipPath: 'inset(0 0 100% 0)' },
            { clipPath: 'inset(0 0 0% 0)', duration: 1, ease: 'power3.inOut' },
        )
        .fromTo(
            image,
            { scale: 1.15 },
            {
                scale: 1,
                duration: 1.2,
                ease: 'power3.out',
                onComplete: () => clearTransform(image),
            },
            0,
        );
}

function maskReveal(element) {
    const svg = element.querySelector('svg');
    if (!svg || !window.gsap || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    gsap.fromTo(
        svg,
        { yPercent: 35, clipPath: 'inset(100% 0 0 0)' },
        {
            yPercent: 0,
            clipPath: 'inset(0% 0% 0% 0%)',
            ease: 'none',
            immediateRender: false,
            scrollTrigger: {
                trigger: element,
                start: 'top bottom',
                end: 'bottom bottom',
                scrub: 0.6,
                invalidateOnRefresh: true,
            },
        },
    );

    // Safety net: if the wordmark is already inside the viewport but the scrub
    // animation never ran, force it visible so it can never stay hidden.
    setTimeout(() => {
        try {
            const rect = element.getBoundingClientRect();
            if (rect.bottom > 0 && rect.top < window.innerHeight) {
                gsap.set(svg, { clearProps: 'transform,clipPath,opacity' });
            }
        } catch (e) {
            // ignore
        }
    }, 4000);
}

function parallax(element) {
    const amount = Number.parseFloat(element.dataset.parallax || '0.15');
    const trigger = element.parentElement || element;

    gsap.fromTo(
        element,
        { yPercent: -amount * 100 },
        {
            yPercent: amount * 100,
            ease: 'none',
            scrollTrigger: {
                trigger,
                start: 'top bottom',
                end: 'bottom top',
                scrub: true,
            },
        },
    );
}

function stagger(parent) {
    const children = [...parent.children].filter(
        (child) => ! child.hasAttribute('data-reveal') && ! child.hasAttribute('data-reveal-image'),
    );

    if (! children.length) {
        return;
    }

    const pinned = Boolean(parent.closest('[data-pin-scroll]'));

    gsap.fromTo(
        children,
        { y: 24, opacity: 0 },
        {
            y: 0,
            opacity: 1,
            duration: 0.7,
            ease: 'power3.out',
            stagger: 0.08,
            scrollTrigger: {
                trigger: parent,
                start: 'top 85%',
                toggleActions: pinned ? 'play none none none' : 'play reverse play reverse',
            },
            onComplete: () => children.forEach(clearTransform),
        },
    );
}

/*
| Auto-discovery keeps every page animated without marking up each card by
| hand. Anything already opted in with data-reveal / data-stagger is left
| alone, as are the hero, the pinned showcase and form controls.
*/
function autoAnimate() {
    const skip = '[data-hero], [data-pin-track], [data-preloader], header, footer, [data-no-reveal]';

    document.querySelectorAll('main .grid').forEach((grid) => {
        if (grid.closest(skip) || grid.closest('form, [data-stagger], [data-reveal]')) {
            return;
        }

        if (grid.hasAttribute('data-stagger') || grid.hasAttribute('data-reveal')) {
            return;
        }

        const children = [...grid.children];

        if (children.length < 2) {
            return;
        }

        if (children.some((child) => child.hasAttribute('data-reveal') || child.hasAttribute('data-reveal-image'))) {
            return;
        }

        stagger(grid);
    });

    document.querySelectorAll('main h1, main h2').forEach((heading) => {
        if (heading.closest(skip)) {
            return;
        }

        if (heading.closest('[data-reveal], [data-stagger], [data-reveal-image]')) {
            return;
        }

        reveal(heading);
    });
}

function pinShowcase() {
    if (prefersReducedMotion) {
        return;
    }

    const section = document.querySelector('[data-pin-scroll]');

    if (! section) {
        return;
    }

    const track = section.querySelector('[data-pin-track]');
    const container = section.querySelector('[data-pin-container]');

    if (! track || ! container) {
        return;
    }

    const media = gsap.matchMedia();

    media.add('(min-width: 1024px)', () => {
        const distance = () => Math.max(0, track.scrollWidth - container.clientWidth);

        const tween = gsap.to(track, {
            x: () => -distance(),
            ease: 'none',
        });

        ScrollTrigger.create({
            trigger: section,
            start: 'top top',
            end: () => '+=' + distance(),
            pin: true,
            scrub: 1,
            animation: tween,
            invalidateOnRefresh: true,
            anticipatePin: 1,
            refreshPriority: 1,
        });

        return () => {
            tween.kill();
        };
    });
}

function showEverythingImmediately() {
    const elements = document.querySelectorAll(
        '[data-reveal], [data-reveal-image], [data-mask-reveal], [data-parallax], [data-stagger] > *',
    );

    gsap.set(elements, {
        opacity: 1,
        x: 0,
        y: 0,
        yPercent: 0,
        scale: 1,
        clipPath: 'inset(0 0 0% 0)',
        clearProps: 'transform,clipPath,opacity',
    });
}

function initAnimations() {
    if (prefersReducedMotion) {
        showEverythingImmediately();

        return;
    }

    document.querySelectorAll('[data-reveal]').forEach(reveal);
    document.querySelectorAll('[data-reveal-image]').forEach(revealImage);
    document.querySelectorAll('[data-mask-reveal]').forEach(maskReveal);
    document.querySelectorAll('[data-parallax]').forEach(parallax);
    document.querySelectorAll('[data-stagger]').forEach(stagger);
    autoAnimate();
    pinShowcase();
    ScrollTrigger.refresh();

    window.addEventListener('load', refresh);
    document.querySelectorAll('img').forEach((image) => {
        if (! image.complete) {
            image.addEventListener('load', refresh, { once: true });
        }
    });

    if (document.fonts?.ready) {
        document.fonts.ready.then(refresh);
    }

    requestAnimationFrame(refresh);
}

initSmoothScroll();

const startAnimations = () => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAnimations, { once: true });

        return;
    }

    initAnimations();
};

if (window.__preloaderDone) {
    startAnimations();
} else {
    window.addEventListener('preloader:done', startAnimations, { once: true });
}