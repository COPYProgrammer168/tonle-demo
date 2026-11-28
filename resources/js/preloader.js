import gsap from 'gsap';

const STORAGE_KEY = 'tv_preloader_seen';
const overlay = document.querySelector('[data-preloader]');
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const readFlag = () => {
    try {
        return window.sessionStorage.getItem(STORAGE_KEY);
    } catch {
        return null;
    }
};

const writeFlag = () => {
    try {
        window.sessionStorage.setItem(STORAGE_KEY, '1');
    } catch {
        // Storage can be unavailable; the preloader still finishes normally.
    }
};

let finished = false;

function finish() {
    if (finished) {
        return;
    }

    finished = true;
    window.__preloaderDone = true;

    document.documentElement.classList.remove('preloader-active');
    document.documentElement.classList.add('preloader-done');
    document.body.classList.remove('overflow-hidden');

    window.lenis?.start();
    overlay?.remove();
    writeFlag();

    window.dispatchEvent(new CustomEvent('preloader:done'));
}

function forceFinish() {
    if (finished) {
        return;
    }

    if (overlay) {
        gsap.set(overlay, { opacity: 0 });
    }

    finish();
}

function initPreloader() {
    const force = overlay?.dataset.force === '1'
        || new URLSearchParams(window.location.search).get('preloader') === '1';

    if (! overlay || (readFlag() && ! force)) {
        finish();

        return;
    }

    if (force) {
        try {
            window.sessionStorage.removeItem(STORAGE_KEY);
        } catch {
            // Ignore storage failures.
        }
    }

    document.body.classList.add('overflow-hidden');
    window.lenis?.stop();

    const hardTimeout = window.setTimeout(forceFinish, 3000);

    if (reduceMotion) {
        const outline = overlay.querySelector('[data-leaf-outline]');
        const veins = overlay.querySelectorAll('[data-leaf-vein]');
        const fill = overlay.querySelector('[data-leaf-fill]');
        const word = overlay.querySelector('[data-preloader-word]');
        const group = overlay.querySelector('[data-preloader-group]');
        const line = overlay.querySelector('[data-preloader-line]');
        const percent = overlay.querySelector('[data-preloader-percent]');

        if (outline) {
            gsap.set(outline, { strokeDashoffset: 0 });
        }

        gsap.set(veins, { opacity: 0.55, strokeDashoffset: 0 });
        gsap.set(fill, { opacity: 1, scale: 1 });

        if (word) {
            gsap.set(word, { opacity: 1, y: 0 });
        }

        if (group) {
            gsap.set(group, { opacity: 1, letterSpacing: '0.35em' });
        }

        if (line) {
            gsap.set(line, { scaleX: 1 });
        }

        if (percent) {
            percent.textContent = '100%';
        }

        gsap.set(overlay, { opacity: 1 });

        gsap.to(overlay, {
            opacity: 0,
            duration: 0.45,
            delay: 0.15,
            ease: 'power1.out',
            onComplete: finish,
        });

        window.setTimeout(forceFinish, 600);

        return;
    }

    try {
        const outline = overlay.querySelector('[data-leaf-outline]');
        const veins = overlay.querySelectorAll('[data-leaf-vein]');
        const fill = overlay.querySelector('[data-leaf-fill]');
        const word = overlay.querySelector('[data-preloader-word]');
        const group = overlay.querySelector('[data-preloader-group]');
        const line = overlay.querySelector('[data-preloader-line]');
        const percent = overlay.querySelector('[data-preloader-percent]');
        const leftPanel = overlay.querySelector('.preloader-panel-left');
        const rightPanel = overlay.querySelector('.preloader-panel-right');

        const outlineLength = outline?.getTotalLength?.() || 420;

        gsap.set(outline, {
            strokeDasharray: outlineLength,
            strokeDashoffset: outlineLength,
        });
        gsap.set(veins, { strokeDasharray: 320, strokeDashoffset: 320, opacity: 0 });
        gsap.set(fill, { opacity: 0, scale: 1, transformOrigin: '50% 50%' });
        gsap.set(word, { opacity: 0, y: 22 });
        gsap.set(group, { opacity: 0, letterSpacing: '0.7em' });
        gsap.set(line, { scaleX: 0, transformOrigin: 'left center' });

        const progress = { value: 0, loaded: 0 };
        const startedAt = performance.now();

        const renderProgress = () => {
            if (line) {
                gsap.set(line, { scaleX: progress.value / 100 });
            }

            if (percent) {
                percent.textContent = Math.round(progress.value) + '%';
            }
        };

        const progressTimer = window.setInterval(() => {
            const elapsed = performance.now() - startedAt;
            const timePart = Math.min(1, elapsed / 2200) * 20;
            const loadPart = (progress.loaded / 3) * 70;
            const target = Math.min(95, loadPart + timePart);

            progress.value += (target - progress.value) * 0.18;
            renderProgress();
        }, 60);

        const markLoaded = () => {
            progress.loaded = 3;
        };

        const heroImage = document.querySelector('[data-hero-image]');
        const heroReady = heroImage
            ? (heroImage.decode
                ? heroImage.decode().catch(() => undefined)
                : new Promise((resolve) => {
                    if (heroImage.complete) {
                        resolve();

                        return;
                    }

                    heroImage.addEventListener('load', resolve, { once: true });
                }))
            : Promise.resolve();

        const fontsReady = document.fonts?.ready ?? Promise.resolve();
        const windowReady = new Promise((resolve) => {
            if (document.readyState === 'complete') {
                resolve();

                return;
            }

            window.addEventListener('load', resolve, { once: true });
        });

        Promise.all([fontsReady, heroReady, windowReady]).then(markLoaded);

        const intro = gsap.timeline();

        intro
            .to(outline, {
                strokeDashoffset: 0,
                duration: 0.9,
                ease: 'power2.inOut',
            })
            .to(veins, {
                strokeDashoffset: 0,
                opacity: 0.55,
                duration: 0.55,
                stagger: 0.06,
                ease: 'power2.out',
            }, '-=0.45')
            .to(fill, {
                opacity: 1,
                duration: 0.4,
                ease: 'power2.out',
            }, '-=0.2')
            .to(fill, {
                scale: 1.06,
                duration: 0.25,
                yoyo: true,
                repeat: 1,
                ease: 'sine.inOut',
            }, '<')
            .to(word, {
                opacity: 1,
                y: 0,
                duration: 0.5,
                ease: 'power3.out',
            }, '-=0.35')
            .to(group, {
                opacity: 1,
                letterSpacing: '0.35em',
                duration: 0.6,
                ease: 'power2.out',
            }, '<0.1');

        let exiting = false;

        const exit = () => {
            if (exiting || finished) {
                return;
            }

            exiting = true;
            window.clearInterval(progressTimer);
            window.clearTimeout(hardTimeout);
            progress.value = 100;
            renderProgress();

            gsap
                .timeline({ onComplete: finish })
                .to(fill, {
                    scale: 0.6,
                    opacity: 0,
                    duration: 0.3,
                    ease: 'power2.in',
                })
                .to(word, {
                    opacity: 0,
                    y: -10,
                    duration: 0.25,
                }, '<')
                .to(leftPanel, {
                    xPercent: -100,
                    duration: 0.6,
                    ease: 'power3.inOut',
                }, '-=0.1')
                .to(rightPanel, {
                    xPercent: 100,
                    duration: 0.6,
                    ease: 'power3.inOut',
                }, '<');
        };

        window.setTimeout(exit, 2200);
    } catch {
        window.clearTimeout(hardTimeout);
        forceFinish();
    }
}

initPreloader();