import gsap from 'gsap';

const AUTOPLAY_INTERVAL = 6000;
const TRANSITION_DURATION = 1.3;
const TEXT_OUT_DURATION = 0.5;
const TEXT_IN_LEAD = 0.4;
const TEXT_IN_DURATION = 0.8;
const SWIPE_THRESHOLD = 45;
const PARALLAX_DEPTH = 0.15;
const IMAGE_READY_TIMEOUT = 4500;

const WIPE_CLOSED = 'inset(0% 0% 0% 100%)';
const WIPE_OPEN = 'inset(0% 0% 0% 0%)';

const clamp = (value, min, max) => Math.min(max, Math.max(min, value));

export default function heroSlider(root) {
    const slides = [...root.querySelectorAll('[data-hero-slide]')];

    if (slides.length < 2) {
        return { destroy() {} };
    }

    const images = slides.map((slide) => slide.querySelector('[data-hero-media]'));
    const copies = [...root.querySelectorAll('[data-hero-copy]')];
    const inners = copies.map((copy) => copy.querySelector('[data-hero-copy-inner]'));
    const lines = copies.map((copy) => [...copy.querySelectorAll('[data-hero-line]')]);
    const parallaxEls = slides.map((slide) => slide.querySelector('[data-hero-parallax]'));
    const ctas = copies.map((copy) => copy.querySelector('[data-hero-cta]'));
    const progressBar = root.querySelector('[data-hero-progress]');
    const counterEl = root.querySelector('[data-hero-counter]');
    const prevBtn = root.querySelector('[data-hero-prev]');
    const nextBtn = root.querySelector('[data-hero-next]');

    const reduceQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    let reduced = reduceQuery.matches;

    let current = 0;
    let busy = false;
    let started = false;
    let destroyed = false;
    let imagesReady = false;
    let pendingTarget = null;
    let autoplay = null;
    let hovering = false;
    let focusWithin = false;
    let pageHidden = document.hidden;
    let heroVisible = true;
    let scrollPaused = false;
    let scrollTimer = null;
    let drag = null;
    let suppressClickUntil = 0;
    let kenBurns = null;
    let parallaxTween = null;
    let progressTween = null;
    let frame = 0;
    let pointerFrame = 0;
    let pointerTarget = { x: 0, y: 0 };

    const finePointer = window.matchMedia('(pointer: fine)');

    const setStack = (active, incoming = null) => {
        slides.forEach((slide, index) => {
            slide.style.zIndex = String(index === active ? 2 : 1);
        });

        if (incoming !== null) {
            slides[incoming].style.zIndex = '3';
            slides[active].style.zIndex = '2';
        }
    };

    const setActive = (index) => {
        slides.forEach((slide, slideIndex) => {
            const active = slideIndex === index;

            slide.setAttribute('aria-hidden', active ? 'false' : 'true');
            copies[slideIndex].setAttribute('aria-hidden', active ? 'false' : 'true');

            if (active) {
                slide.removeAttribute('inert');
            } else {
                slide.setAttribute('inert', '');
            }
        });
    };

    const updateCounter = () => {
        if (!counterEl) {
            return;
        }

        counterEl.textContent = String(current + 1).padStart(2, '0')
            + ' / '
            + String(slides.length).padStart(2, '0');
    };

    const resetParallax = (index) => {
        const el = parallaxEls[index];

        if (el) {
            gsap.killTweensOf(el);
            gsap.set(el, { xPercent: 0, yPercent: 0, scale: 1 });
        }
    };

    const setInitialState = () => {
        images.forEach((image, index) => {
            gsap.set(image, {
                clipPath: index === current ? WIPE_OPEN : WIPE_CLOSED,
                scale: 1,
                xPercent: 0,
                y: 0,
                opacity: 1,
            });
        });

        copies.forEach((copy, index) => {
            gsap.set(copy, { autoAlpha: index === current ? 1 : 0 });
            gsap.set(inners[index], { y: 0, opacity: 1 });
            gsap.set(lines[index], { yPercent: 115, y: 0, opacity: 0 });
        });

        updateCounter();
        setActive(current);
        setStack(current);
    };

    const stopProgress = () => {
        if (progressTween) {
            progressTween.kill();
            progressTween = null;
        }
    };

    const clearAutoplay = () => {
        if (autoplay !== null) {
            window.clearTimeout(autoplay);
            autoplay = null;
        }

        stopProgress();
    };

    const autoplayAllowed = () => started
        && imagesReady
        && !busy
        && !hovering
        && !focusWithin
        && !pageHidden
        && heroVisible
        && !scrollPaused
        && !destroyed;

    /*
    | The progress line is the master autoplay clock: it fills over one
    | interval and then advances the slide. Pausing the tween pauses autoplay,
    | so the bar and the timer can never drift apart. If the controls are
    | removed (hero.show_controls = false) it falls back to a plain timer.
    */
    const scheduleAutoplay = () => {
        clearAutoplay();

        if (!autoplayAllowed()) {
            return;
        }

        if (!progressBar) {
            autoplay = window.setTimeout(() => {
                autoplay = null;
                transitionTo(current + 1);
            }, AUTOPLAY_INTERVAL);

            return;
        }

        gsap.set(progressBar, { scaleX: 0 });

        progressTween = gsap.to(progressBar, {
            scaleX: 1,
            duration: AUTOPLAY_INTERVAL / 1000,
            ease: 'none',
            onComplete: () => {
                progressTween = null;
                transitionTo(current + 1);
            },
        });
    };

    const stopKenBurns = () => {
        if (kenBurns) {
            kenBurns.kill();
            kenBurns = null;
        }
    };

    const pauseKenBurns = () => {
        kenBurns?.pause();
    };

    const syncKenBurns = () => {
        if (!started || !imagesReady || busy || pageHidden || !heroVisible || reduced || destroyed) {
            pauseKenBurns();

            return;
        }

        if (!kenBurns) {
            const image = images[current];
            const scale = Number(gsap.getProperty(image, 'scale')) || 1;

            if (scale >= 1.069) {
                return;
            }

            kenBurns = gsap.to(image, {
                scale: 1.07,
                duration: 6.8,
                ease: 'sine.inOut',
                onComplete: () => {
                    kenBurns = null;
                },
            });

            return;
        }

        kenBurns.resume();
    };

    const updateScrollEffects = () => {
        if (reduced || destroyed) {
            return;
        }

        const rect = root.getBoundingClientRect();
        const height = rect.height || window.innerHeight || 1;
        const progress = clamp(-rect.top / height, 0, 1);
        const image = images[current];
        const inner = inners[current];

        if (parallaxTween) {
            parallaxTween.kill();
            parallaxTween = null;
        }

        if (image) {
            parallaxTween = gsap.to(image, {
                y: progress * height * PARALLAX_DEPTH,
                duration: 0.4,
                ease: 'power2.out',
                overwrite: 'auto',
            });
        }

        if (inner) {
            gsap.to(inner, {
                y: -progress * 36,
                opacity: 1 - progress * 0.85,
                duration: 0.4,
                ease: 'power2.out',
                overwrite: 'auto',
            });
        }
    };

    const flushPending = () => {
        if (pendingTarget === null || !started || !imagesReady || busy || destroyed) {
            return false;
        }

        const target = pendingTarget;
        pendingTarget = null;
        const normalized = ((target % slides.length) + slides.length) % slides.length;

        if (normalized === current) {
            return false;
        }

        transitionTo(target, { fromUser: true });

        return true;
    };

    const transitionTo = (target, { fromUser = false } = {}) => {
        if (destroyed || !started) {
            return;
        }

        const incoming = ((target % slides.length) + slides.length) % slides.length;

        if (incoming === current) {
            return;
        }

        if (!imagesReady) {
            pendingTarget = incoming;

            return;
        }

        if (busy) {
            return;
        }

        busy = true;
        clearAutoplay();
        stopKenBurns();

        const outgoing = current;

        setActive(incoming);
        setStack(outgoing, incoming);

        gsap.set(copies[incoming], { autoAlpha: 1 });
        gsap.set(inners[incoming], { y: 0, opacity: 1 });

        const finish = () => {
            if (destroyed) {
                return;
            }

            busy = false;
            current = incoming;

            setStack(current);
            updateCounter();
            resetParallax(outgoing);
            gsap.killTweensOf(images[outgoing]);
            gsap.killTweensOf(inners[outgoing]);
            gsap.set(images[outgoing], {
                clipPath: WIPE_CLOSED,
                scale: 1,
                xPercent: 0,
                y: 0,
                opacity: 1,
            });
            gsap.set(copies[outgoing], { autoAlpha: 0 });
            gsap.set(inners[outgoing], { y: 0, opacity: 1 });
            gsap.set(lines[outgoing], { yPercent: 115, y: 0, opacity: 0 });

            updateScrollEffects();

            if (!flushPending()) {
                syncKenBurns();
                scheduleAutoplay();
            }
        };

        if (reduced) {
            gsap.set(images[incoming], {
                clipPath: WIPE_OPEN,
                scale: 1,
                xPercent: 0,
                y: 0,
                opacity: 0,
            });
            gsap.set(lines[incoming], { yPercent: 0, y: 0, opacity: 1 });
            gsap.set(copies[outgoing], { autoAlpha: 0 });

            gsap.timeline({ onComplete: finish })
                .to(images[outgoing], { opacity: 0, duration: 0.5, ease: 'none' }, 0)
                .to(images[incoming], { opacity: 1, duration: 0.5, ease: 'none' }, 0);

            return;
        }

        gsap.set(images[incoming], {
            clipPath: WIPE_CLOSED,
            scale: 1.2,
            xPercent: 0,
            y: 0,
            opacity: 1,
        });
        gsap.set(lines[incoming], { yPercent: 115, y: 0, opacity: 0 });

        const timeline = gsap.timeline({
            defaults: { overwrite: 'auto' },
            onComplete: finish,
        });

        timeline.to(lines[outgoing], {
            yPercent: -110,
            y: 0,
            opacity: 0,
            duration: TEXT_OUT_DURATION,
            stagger: 0.06,
            ease: 'power3.in',
        }, 0);

        timeline.fromTo(images[incoming], {
            clipPath: WIPE_CLOSED,
            scale: 1.2,
        }, {
            clipPath: WIPE_OPEN,
            scale: 1,
            duration: TRANSITION_DURATION,
            ease: 'power3.inOut',
        }, 0);

        timeline.to(images[outgoing], {
            xPercent: -12,
            opacity: 0.72,
            duration: TRANSITION_DURATION,
            ease: 'power3.inOut',
        }, 0);

        timeline.fromTo(lines[incoming], {
            yPercent: 115,
            y: 0,
            opacity: 0,
        }, {
            yPercent: 0,
            y: 0,
            opacity: 1,
            duration: TEXT_IN_DURATION,
            stagger: 0.1,
            ease: 'power3.out',
        }, TEXT_IN_LEAD);
    };

    const playEntrance = () => {
        if (started || destroyed) {
            return;
        }

        started = true;

        if (reduced) {
            gsap.set(images[0], {
                clipPath: WIPE_OPEN,
                scale: 1,
                xPercent: 0,
                y: 0,
                opacity: 1,
            });
            gsap.set(copies[0], { autoAlpha: 1 });
            gsap.set(inners[0], { y: 0, opacity: 1 });
            gsap.set(lines[0], { yPercent: 0, y: 0, opacity: 1 });

            updateScrollEffects();
            syncKenBurns();
            scheduleAutoplay();

            return;
        }

        busy = true;

        const timeline = gsap.timeline({
            onComplete: () => {
                busy = false;

                if (!flushPending()) {
                    syncKenBurns();
                    scheduleAutoplay();
                }
            },
        });

        timeline.fromTo(images[0], { scale: 1.06 }, {
            scale: 1,
            duration: 1.8,
            ease: 'power2.out',
        }, 0);

        timeline.fromTo(lines[0], { yPercent: 115, y: 0, opacity: 0 }, {
            yPercent: 0,
            y: 0,
            opacity: 1,
            duration: 1,
            stagger: 0.12,
            ease: 'power3.out',
        }, 0.25);
    };

    const waitForPreloader = () => {
        if (window.__preloaderDone || document.documentElement.classList.contains('preloader-done')) {
            playEntrance();

            return;
        }

        window.addEventListener('preloader:done', playEntrance, { once: true });
        window.setTimeout(playEntrance, 4000);
    };

    const go = (direction) => {
        if (destroyed || busy || !started) {
            return;
        }

        if (!imagesReady) {
            pendingTarget = (current + direction + slides.length) % slides.length;

            return;
        }

        transitionTo(current + direction, { fromUser: true });
    };

    const onKeyDown = (event) => {
        if (event.defaultPrevented || event.metaKey || event.ctrlKey || event.altKey) {
            return;
        }

        if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') {
            return;
        }

        const target = event.target;

        if (target instanceof Element && target.closest('input, textarea, select, [contenteditable="true"]')) {
            return;
        }

        const active = document.activeElement;
        const keyboardAllowed = root.contains(active)
            || active === document.body
            || active === document.documentElement
            || active === null;

        if (!keyboardAllowed || !heroVisible) {
            return;
        }

        event.preventDefault();
        go(event.key === 'ArrowRight' ? 1 : -1);
    };

    const onPointerDown = (event) => {
        if (destroyed || !started || busy) {
            return;
        }

        if (event.pointerType === 'mouse' && event.button !== 0) {
            return;
        }

        drag = {
            x: event.clientX,
            y: event.clientY,
            id: event.pointerId,
            horizontal: null,
        };
    };

    const onPointerMove = (event) => {
        if (!drag || event.pointerId !== drag.id) {
            return;
        }

        const dx = event.clientX - drag.x;
        const dy = event.clientY - drag.y;

        if (drag.horizontal === null && (Math.abs(dx) > 10 || Math.abs(dy) > 10)) {
            drag.horizontal = Math.abs(dx) > Math.abs(dy);
        }

        if (drag.horizontal && Math.abs(dx) > SWIPE_THRESHOLD) {
            suppressClickUntil = performance.now() + 350;
            drag = null;
            go(dx < 0 ? 1 : -1);
        }
    };

    const endDrag = (event) => {
        if (!drag || (event && event.pointerId !== drag.id)) {
            return;
        }

        if (drag.horizontal) {
            suppressClickUntil = performance.now() + 350;
        }

        drag = null;
    };

    const onClickCapture = (event) => {
        if (performance.now() < suppressClickUntil) {
            event.preventDefault();
            event.stopPropagation();
        }
    };

    const onPointerEnter = (event) => {
        if (event.pointerType === 'touch') {
            return;
        }

        hovering = true;
        clearAutoplay();
    };

    const onPointerLeave = (event) => {
        if (event.pointerType === 'touch' || drag) {
            return;
        }

        hovering = false;
        scheduleAutoplay();
    };

    const applyPointerParallax = () => {
        pointerFrame = 0;

        if (reduced || destroyed) {
            return;
        }

        const el = parallaxEls[current];

        if (!el) {
            return;
        }

        gsap.to(el, {
            xPercent: pointerTarget.x * 2.2,
            yPercent: pointerTarget.y * 2.2,
            scale: 1.05,
            duration: 0.6,
            ease: 'power2.out',
            overwrite: 'auto',
        });
    };

    const onHeroPointerMove = (event) => {
        if (reduced || destroyed || event.pointerType === 'touch' || !finePointer.matches) {
            return;
        }

        const nx = (event.clientX / window.innerWidth) * 2 - 1;
        const ny = (event.clientY / window.innerHeight) * 2 - 1;

        pointerTarget.x = -nx;
        pointerTarget.y = -ny;

        if (!pointerFrame) {
            pointerFrame = window.requestAnimationFrame(applyPointerParallax);
        }

        const cta = ctas[current];

        if (!cta) {
            return;
        }

        const rect = cta.getBoundingClientRect();
        const cx = rect.left + rect.width / 2;
        const cy = rect.top + rect.height / 2;
        const distance = Math.hypot(event.clientX - cx, event.clientY - cy);

        if (distance < 170) {
            const dx = (event.clientX - cx) / (rect.width / 2);
            const dy = (event.clientY - cy) / (rect.height / 2);

            gsap.to(cta, {
                x: clamp(dx, -1, 1) * 6,
                y: clamp(dy, -1, 1) * 6,
                duration: 0.4,
                ease: 'power2.out',
                overwrite: 'auto',
            });
        } else {
            gsap.to(cta, { x: 0, y: 0, duration: 0.5, ease: 'power2.out', overwrite: 'auto' });
        }
    };

    const onHeroPointerLeave = () => {
        pointerTarget.x = 0;
        pointerTarget.y = 0;

        if (!pointerFrame) {
            pointerFrame = window.requestAnimationFrame(applyPointerParallax);
        }

        const cta = ctas[current];

        if (cta) {
            gsap.to(cta, { x: 0, y: 0, duration: 0.5, ease: 'power2.out', overwrite: 'auto' });
        }
    };

    const onFocusIn = () => {
        focusWithin = true;
        clearAutoplay();
    };

    const onFocusOut = (event) => {
        if (!root.contains(event.relatedTarget)) {
            focusWithin = false;
            scheduleAutoplay();
        }
    };

    const onVisibilityChange = () => {
        pageHidden = document.hidden;

        if (pageHidden) {
            clearAutoplay();
            pauseKenBurns();
        } else {
            scheduleAutoplay();
            syncKenBurns();
        }
    };

    const onScroll = () => {
        root.classList.toggle('hero-scrolled', window.scrollY > 40);
        scrollPaused = true;
        clearAutoplay();

        if (scrollTimer !== null) {
            window.clearTimeout(scrollTimer);
        }

        scrollTimer = window.setTimeout(() => {
            scrollTimer = null;
            scrollPaused = false;
            scheduleAutoplay();
        }, 180);

        if (!frame) {
            frame = window.requestAnimationFrame(() => {
                frame = 0;
                updateScrollEffects();
            });
        }
    };

    const onResize = () => {
        if (!frame) {
            frame = window.requestAnimationFrame(() => {
                frame = 0;
                updateScrollEffects();
            });
        }
    };

    const observer = 'IntersectionObserver' in window
        ? new IntersectionObserver((entries) => {
            const entry = entries[0];
            heroVisible = Boolean(entry && entry.isIntersecting && entry.intersectionRatio >= 0.5);

            if (heroVisible) {
                scheduleAutoplay();
                syncKenBurns();
            } else {
                clearAutoplay();
                pauseKenBurns();
            }
        }, { threshold: [0, 0.25, 0.5, 0.75, 1] })
        : null;

    const onReduceChange = (event) => {
        reduced = event.matches;

        if (reduced) {
            stopKenBurns();

            if (parallaxTween) {
                parallaxTween.kill();
                parallaxTween = null;
            }

            if (pointerFrame) {
                window.cancelAnimationFrame(pointerFrame);
                pointerFrame = 0;
            }

            gsap.set(images, { scale: 1, y: 0 });
            gsap.set(inners, { y: 0, opacity: 1 });
            gsap.set(ctas, { x: 0, y: 0 });
            resetParallax(current);
        } else {
            updateScrollEffects();
            syncKenBurns();
        }

        scheduleAutoplay();
    };

    const decodeImage = (image) => {
        if (!image) {
            return Promise.resolve();
        }

        if (image.decode) {
            return image.decode().catch(() => undefined);
        }

        return new Promise((resolve) => {
            if (image.complete) {
                resolve();

                return;
            }

            image.addEventListener('load', resolve, { once: true });
            image.addEventListener('error', resolve, { once: true });
        });
    };

    setInitialState();

    root.addEventListener('pointerdown', onPointerDown);
    window.addEventListener('pointermove', onPointerMove, { passive: true });
    window.addEventListener('pointerup', endDrag);
    window.addEventListener('pointercancel', endDrag);
    root.addEventListener('click', onClickCapture, true);
    root.addEventListener('pointerenter', onPointerEnter);
    root.addEventListener('pointerleave', onPointerLeave);
    root.addEventListener('pointermove', onHeroPointerMove, { passive: true });
    root.addEventListener('pointerleave', onHeroPointerLeave);
    root.addEventListener('focusin', onFocusIn);
    root.addEventListener('focusout', onFocusOut);
    prevBtn?.addEventListener('click', () => go(-1));
    nextBtn?.addEventListener('click', () => go(1));
    window.addEventListener('keydown', onKeyDown);
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onResize, { passive: true });
    document.addEventListener('visibilitychange', onVisibilityChange);
    reduceQuery.addEventListener?.('change', onReduceChange);

    observer?.observe(root);

    Promise.race([
        Promise.all(images.map(decodeImage)),
        new Promise((resolve) => window.setTimeout(resolve, IMAGE_READY_TIMEOUT)),
    ]).then(() => {
        if (destroyed) {
            return;
        }

        imagesReady = true;

        if (!flushPending()) {
            syncKenBurns();
            scheduleAutoplay();
        }
    });

    waitForPreloader();

    return {
        next: () => go(1),
        prev: () => go(-1),
        goTo: (index) => {
            if (destroyed || busy) {
                return;
            }

            transitionTo(index, { fromUser: true });
        },
        destroy() {
            destroyed = true;
            clearAutoplay();
            stopKenBurns();

            if (scrollTimer !== null) {
                window.clearTimeout(scrollTimer);
            }

        if (frame) {
            window.cancelAnimationFrame(frame);
        }

        if (pointerFrame) {
            window.cancelAnimationFrame(pointerFrame);
        }

        if (parallaxTween) {
            parallaxTween.kill();
        }

        observer?.disconnect();
        reduceQuery.removeEventListener?.('change', onReduceChange);

        gsap.killTweensOf(images);
        gsap.killTweensOf(copies);
        gsap.killTweensOf(inners);
        gsap.killTweensOf(lines.flat());
        gsap.killTweensOf(parallaxEls.filter(Boolean));
        gsap.killTweensOf(ctas.filter(Boolean));

        root.removeEventListener('pointerdown', onPointerDown);
        window.removeEventListener('pointermove', onPointerMove);
        window.removeEventListener('pointerup', endDrag);
        window.removeEventListener('pointercancel', endDrag);
        root.removeEventListener('click', onClickCapture, true);
        root.removeEventListener('pointerenter', onPointerEnter);
        root.removeEventListener('pointerleave', onPointerLeave);
        root.removeEventListener('pointermove', onHeroPointerMove);
        root.removeEventListener('pointerleave', onHeroPointerLeave);
        root.removeEventListener('focusin', onFocusIn);
            root.removeEventListener('focusout', onFocusOut);
            window.removeEventListener('keydown', onKeyDown);
            window.removeEventListener('scroll', onScroll);
            window.removeEventListener('resize', onResize);
            document.removeEventListener('visibilitychange', onVisibilityChange);
            window.removeEventListener('preloader:done', playEntrance);
        },
    };
}
