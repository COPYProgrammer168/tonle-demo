import '../css/app.css';
import '../css/scroll-animations.css';

import '@fontsource/playfair-display/latin-600.css';
import '@fontsource/playfair-display/latin-700.css';
import '@fontsource/noto-serif-khmer/khmer-500.css';
import '@fontsource/noto-serif-khmer/khmer-600.css';
import '@fontsource/noto-serif-khmer/khmer-700.css';
import '@fontsource/kantumruy-pro/khmer-400.css';
import '@fontsource/kantumruy-pro/khmer-500.css';
import '@fontsource/kantumruy-pro/khmer-600.css';
import '@fontsource/inter/latin-400.css';
import '@fontsource/inter/latin-500.css';
import '@fontsource/inter/latin-600.css';
import '@fontsource/noto-sans-khmer/khmer-400.css';
import '@fontsource/noto-sans-khmer/khmer-500.css';

import './bootstrap';
import Alpine from 'alpinejs';
import './preloader.js';
import './animations.js';
import './scroll-animations.js';
import heroSlider from './hero-slider.js';

window.Alpine = Alpine;

/*
|--------------------------------------------------------------------------
| Hero carousel
|--------------------------------------------------------------------------
| Full-screen, three-slide hero. Driven by GSAP rather than Alpine so the
| image wipe, the block-level text stagger and the scroll parallax share one
| timeline and cannot fight each other.
|
*/
const initHero = () => {
    const hero = document.querySelector('[data-hero]');

    if (hero && ! hero.dataset.heroReady) {
        hero.dataset.heroReady = '1';
        hero._slider = heroSlider(hero);
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initHero, { once: true });
} else {
    initHero();
}

Alpine.data('floatingNav', (isHome = false, activeIndex = 0) => ({
    scrolled: false,
    atTop: true,
    navHidden: false,
    menuOpen: false,
    contactOpen: false,
    indicator: { left: 0, width: 0 },
    activeIndex,
    ticking: false,
    isHome,

    get solid() {
        return this.scrolled || !this.isHome;
    },

    init() {
        this._onScroll = () => this.onScroll();
        this._onResize = () => this.onResize();

        window.addEventListener('scroll', this._onScroll, { passive: true });
        window.addEventListener('resize', this._onResize, { passive: true });

        this.update();
        this.$nextTick(() => this.setIndicatorToActive());
    },

    destroy() {
        window.removeEventListener('scroll', this._onScroll);
        window.removeEventListener('resize', this._onResize);
        document.body.classList.remove('overflow-hidden');
        window.lenis?.start();
    },

    onScroll() {
        if (this.ticking) {
            return;
        }

        this.ticking = true;

        requestAnimationFrame(() => {
            this.update();
            this.ticking = false;
        });
    },

    update() {
        const y = window.scrollY;

        this.atTop = y <= 80;
        this.scrolled = y > 80;

        // Keep the navbar visible at all times; it switches to the glass
        // background once the page is scrolled.
        this.navHidden = false;
    },

    onResize() {
        this.setIndicatorToActive();
    },

    setIndicator(el) {
        if (! el) {
            return;
        }

        this.indicator = { left: el.offsetLeft, width: el.offsetWidth };
    },

    setIndicatorToActive() {
        const el = this.$refs['link' + this.activeIndex];

        if (! el) {
            this.indicator = { left: 0, width: 0 };

            return;
        }

        this.setIndicator(el);
    },

    openMenu() {
        this.menuOpen = true;
        this.navHidden = false;
        window.lenis?.stop();

        this.$nextTick(() => {
            this.$refs.overlay?.querySelector('a[href], button')?.focus();
        });
    },

    closeMenu() {
        this.menuOpen = false;
        window.lenis?.start();

        this.$nextTick(() => this.$refs.hamburger?.focus());
    },

    trapTab(event) {
        const overlay = this.$refs.overlay;

        if (! overlay) {
            return;
        }

        const focusable = [...overlay.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])')]
            .filter((el) => el.offsetParent !== null);

        if (! focusable.length) {
            return;
        }

        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (! event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    },
}));

Alpine.data('newsCarousel', () => ({
    canPrev: false,
    canNext: true,
    drag: { active: false, startX: 0, startScroll: 0, moved: false },

    init() {
        this._onScroll = () => this.update();

        this.$nextTick(() => {
            this.update();
            this.$refs.track?.addEventListener('scroll', this._onScroll, { passive: true });
        });
    },

    destroy() {
        this.$refs.track?.removeEventListener('scroll', this._onScroll);
    },

    update() {
        const track = this.$refs.track;

        if (! track) {
            return;
        }

        this.canPrev = track.scrollLeft > 8;
        this.canNext = track.scrollLeft + track.clientWidth < track.scrollWidth - 8;
    },

    step(direction) {
        const track = this.$refs.track;

        if (! track) {
            return;
        }

        track.scrollBy({ left: direction * track.clientWidth * 0.8, behavior: 'smooth' });
    },

    onPointerDown(event) {
        if (event.pointerType !== 'mouse') {
            return;
        }

        const track = this.$refs.track;

        this.drag.active = true;
        this.drag.moved = false;
        this.drag.startX = event.clientX;
        this.drag.startScroll = track.scrollLeft;
    },

    onPointerMove(event) {
        if (! this.drag.active) {
            return;
        }

        const delta = event.clientX - this.drag.startX;

        if (Math.abs(delta) > 3) {
            this.drag.moved = true;
        }

        this.$refs.track.scrollLeft = this.drag.startScroll - delta;
    },

    onPointerUp() {
        this.drag.active = false;
    },

    onClickCapture(event) {
        if (this.drag.moved) {
            event.preventDefault();
            event.stopPropagation();
            this.drag.moved = false;
        }
    },
}));

Alpine.data('newsletter', () => ({
    loading: false,
    ok: false,
    message: '',

    async submit(event) {
        event.preventDefault();

        if (this.loading) {
            return;
        }

        const form = event.target;

        this.loading = true;
        this.message = '';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (response.status === 422) {
                const payload = await response.json().catch(() => ({}));
                this.ok = false;
                this.message = payload.errors?.email?.[0] || payload.message || this.t('error');

                return;
            }

            if (! response.ok) {
                throw new Error('status-' + response.status);
            }

            this.ok = true;
            this.message = this.t('success');
            form.reset();
        } catch (error) {
            this.ok = false;
            this.message = this.t('network');
        } finally {
            this.loading = false;
        }
    },

    t(key) {
        return window.__newsletterI18n?.[key] || key;
    },
}));

Alpine.data('backToTop', () => ({
    show: false,
    progress: 0,
    circumference: 2 * Math.PI * 20,

    init() {
        this._onScroll = () => {
            const y = window.scrollY;
            const max = document.documentElement.scrollHeight - window.innerHeight;

            this.show = y > 400;
            this.progress = max > 0 ? Math.min(1, Math.max(0, y / max)) : 0;
        };

        window.addEventListener('scroll', this._onScroll, { passive: true });
        window.addEventListener('resize', this._onScroll, { passive: true });
        this._onScroll();
    },

    destroy() {
        window.removeEventListener('scroll', this._onScroll);
        window.removeEventListener('resize', this._onScroll);
    },

    toTop() {
        if (window.lenis) {
            window.lenis.scrollTo(0, { duration: 1.2 });
        } else {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    },
}));

Alpine.data('applyModal', () => ({
    open: false,
    job: { id: null, slug: null, title: '', location: '', department: '' },
    errors: {},
    fileName: '',
    loading: false,
    success: false,
    formError: '',
    lastTrigger: null,
    autoCloseTimer: null,

    init() {
        this._onOpen = (event) => this.openWith(event.detail || {}, event.target);
        this._onKey = (event) => {
            if (event.key === 'Escape' && this.open) {
                event.preventDefault();
                this.close();
            }
        };

        // Expose the opener as soon as Alpine initialises so the plain
        // onclick handlers on the careers pages can reach it before the
        // modal has ever been opened.
        window.__applyModal = this;
        window.openApplyModal = (detail = {}) => this.openWith(detail || {}, document.activeElement);

        window.addEventListener('open-apply', this._onOpen);
        window.addEventListener('keydown', this._onKey);

        const slug = new URLSearchParams(window.location.search).get('apply');

        if (slug) {
            const map = this.jobMap();

            this.$nextTick(() => this.openWith(map[slug] || { slug }, null));
        }
    },

    destroy() {
        window.removeEventListener('open-apply', this._onOpen);
        window.removeEventListener('keydown', this._onKey);
        window.clearTimeout(this.autoCloseTimer);
        this.unlock();
    },

    jobMap() {
        try {
            const el = document.getElementById('careers-jobs');

            return el ? JSON.parse(el.textContent) : {};
        } catch (error) {
            return {};
        }
    },

    openWith(detail, trigger) {
        this.job = {
            id: detail.id ?? null,
            slug: detail.slug ?? null,
            title: detail.title ?? '',
            location: detail.location ?? '',
            department: detail.department ?? '',
        };

        this.errors = {};
        this.fileName = '';
        this.loading = false;
        this.success = false;
        this.formError = '';
        this.lastTrigger = trigger || document.activeElement;
        this.open = true;

    this.$nextTick(() => {
        this.lock();
        this.$refs.panel?.querySelector('input:not([type="hidden"]), select, textarea, button')?.focus();
    });
    },

    lock() {
        document.body.classList.add('overflow-hidden');
        document.documentElement.style.setProperty('scrollbar-gutter', 'stable');
        window.lenis?.stop();
    },

    unlock() {
        document.body.classList.remove('overflow-hidden');
        document.documentElement.style.removeProperty('scrollbar-gutter');
        window.lenis?.start();

        if (this.lastTrigger && typeof this.lastTrigger.focus === 'function') {
            this.lastTrigger.focus();
        }
    },

    close() {
        if (! this.open) {
            return;
        }

        this.open = false;
        window.clearTimeout(this.autoCloseTimer);
        this.unlock();
    },

    trapFocus(event) {
        if (event.key !== 'Tab') {
            return;
        }

        const panel = this.$refs.panel;

        if (! panel) {
            return;
        }

        const focusable = [...panel.querySelectorAll('a[href], button:not([disabled]), input:not([type="hidden"]):not([disabled]), select, textarea, [tabindex]:not([tabindex="-1"])')]
            .filter((el) => el.offsetParent !== null);

        if (! focusable.length) {
            return;
        }

        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (! event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    },

    t(key) {
        return window.__applyI18n?.[key] || key;
    },

    onFileChange(event) {
        const file = event.target.files?.[0];

        this.errors = { ...this.errors, cv: '' };

        if (! file) {
            this.fileName = '';

            return;
        }

        if (! /\.(pdf|doc|docx)$/i.test(file.name)) {
            this.errors.cv = this.t('cv_type');
            this.fileName = '';
            event.target.value = '';

            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            this.errors.cv = this.t('cv_size');
            this.fileName = '';
            event.target.value = '';

            return;
        }

        this.fileName = file.name;
    },

    removeFile() {
        this.fileName = '';
        this.errors = { ...this.errors, cv: '' };

        if (this.$refs.cv) {
            this.$refs.cv.value = '';
        }
    },

    validate() {
        const data = new FormData(this.$refs.form);
        const next = {};

        if (! String(data.get('name') || '').trim()) {
            next.name = this.t('name');
        }

        const email = String(data.get('email') || '').trim();

        if (! email) {
            next.email = this.t('email');
        } else if (! /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            next.email = this.t('email');
        }

        if (! String(data.get('phone') || '').trim()) {
            next.phone = this.t('phone');
        }

        const file = data.get('cv');

        if (! file || ! file.name) {
            next.cv = this.t('cv');
        }

        this.errors = next;

        return Object.keys(next).length === 0;
    },

    focusFirstError() {
        const first = Object.keys(this.errors)[0];

        if (first) {
            this.$refs['field-' + first]?.focus();
        }
    },

    async submit(event) {
        event.preventDefault();

        if (this.loading || this.success) {
            return;
        }

        this.formError = '';

        if (! this.validate()) {
            this.$nextTick(() => this.focusFirstError());

            return;
        }

        const form = this.$refs.form;
        const data = new FormData(form);

        data.set('job_id', this.job.id ?? '');
        this.loading = true;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: data,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (response.status === 422) {
                const payload = await response.json().catch(() => ({}));
                const errors = payload.errors || {};
                const mapped = {};

                Object.keys(errors).forEach((key) => {
                    mapped[key] = Array.isArray(errors[key]) ? errors[key][0] : errors[key];
                });

                this.errors = mapped;
                this.loading = false;
                this.$nextTick(() => this.focusFirstError());

                return;
            }

            if (! response.ok) {
                throw new Error('status-' + response.status);
            }

            this.loading = false;
            this.success = true;
            form.reset();
            this.fileName = '';
            this.autoCloseTimer = window.setTimeout(() => this.close(), 5000);
        } catch (error) {
            this.loading = false;
            this.formError = this.t('network');
        }
    },
}));

Alpine.start();

/*
|--------------------------------------------------------------------------
| Missing-image fallback
|--------------------------------------------------------------------------
| Any <img> that fails to load is hidden and its container receives a
| soft gradient so the layout never collapses.
|
*/
document.addEventListener('error', (event) => {
    const target = event.target;

    if (! (target instanceof HTMLImageElement) || target.dataset.fallbackApplied) {
        return;
    }

    target.dataset.fallbackApplied = 'true';
    target.classList.add('hidden');

    const parent = target.parentElement;

    if (parent) {
        parent.classList.add('img-fallback');

        const fallback = parent.querySelector('[data-fallback]');

        if (fallback) {
            fallback.classList.remove('hidden');
        }
    }
}, true);