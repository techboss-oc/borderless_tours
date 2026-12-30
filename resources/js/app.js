import Alpine from 'alpinejs';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import { renderIcons } from './icons';

window.Alpine = Alpine;
gsap.registerPlugin(ScrollTrigger);

const root = document.documentElement;
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const finePointer = window.matchMedia('(pointer: fine)').matches;

/* ---------------------------------------------------------------------------
   Alpine components
--------------------------------------------------------------------------- */
Alpine.data('siteHeader', (overHero = true) => ({
    open: false,
    scrolled: false,
    menu: null,
    overHero,
    init() {
        const update = () => { this.scrolled = window.scrollY > 40; };
        update();
        window.addEventListener('scroll', update, { passive: true });
        this.$watch('open', (v) => {
            document.documentElement.classList.toggle('overflow-hidden', v);
            if (window.__lenis) { v ? window.__lenis.stop() : window.__lenis.start(); }
            this.$nextTick(() => renderIcons(this.$root));
        });
    },
}));

Alpine.data('heroSlider', (interval = 7000) => ({
    index: 0,
    slides: 0,
    timer: null,
    init() {
        this.slides = this.$root.querySelectorAll('.hero-slide').length;
        if (this.slides > 1 && !reduceMotion) { this.timer = setInterval(() => this.next(), interval); }
    },
    next() { this.go((this.index + 1) % this.slides); },
    go(i) { this.index = i; },
}));

Alpine.data('counterNumber', () => ({}));

Alpine.data('tourFilter', () => ({
    destination: '',
    category: '',
    price: '',
    visible: 0,
    canPrev: false,
    canNext: false,
    activeDot: 0,
    dotCount: 0,
    init() {
        this.apply();
        window.addEventListener('resize', () => this.updateNav(), { passive: true });
    },
    apply() {
        let n = 0;
        const revealed = [];
        this.$root.querySelectorAll('[data-tour]').forEach((el) => {
            const d = el.dataset;
            const price = parseFloat(d.price || '0');
            let ok = true;
            if (this.destination && d.destination !== this.destination) ok = false;
            if (this.category && d.category !== this.category) ok = false;
            if (this.price) {
                const [min, max] = this.price.split('-').map(Number);
                if (price && (price < min || (max && price > max))) ok = false;
                if (!price && (min > 0)) ok = false;
            }
            const wasHidden = el.classList.contains('hidden');
            el.classList.toggle('hidden', !ok);
            if (ok) {
                n++;
                if (wasHidden) revealed.push(el);
            }
        });
        this.visible = n;
        this.$nextTick(() => {
            if (this.$refs.track) {
                this.$refs.track.scrollTo({ left: 0, behavior: 'auto' });
            }
            if (revealed.length && !reduceMotion) {
                gsap.to(revealed, {
                    opacity: 1, x: 0, y: 0, scale: 1, duration: 0.65, ease: 'expo.out', stagger: 0.06,
                    onComplete: () => {
                        revealed.forEach((el) => el.classList.add('is-revealed'));
                        gsap.set(revealed, { clearProps: 'transform,opacity,will-change' });
                    },
                });
            }
            this.updateNav();
            ScrollTrigger.refresh();
        });
    },
    updateNav() {
        const track = this.$refs.track;
        if (!track) return;
        const max = Math.max(0, track.scrollWidth - track.clientWidth);
        this.canPrev = track.scrollLeft > 8;
        this.canNext = track.scrollLeft < max - 8;
        const card = track.querySelector('[data-tour]:not(.hidden)');
        const step = card ? card.getBoundingClientRect().width + 24 : 360;
        const pages = max > 8 ? Math.max(2, Math.round(max / step) + 1) : 0;
        this.dotCount = pages;
        this.activeDot = pages > 1 ? Math.min(pages - 1, Math.round((track.scrollLeft / max) * (pages - 1))) : 0;
    },
    scrollTrack(dir) {
        const track = this.$refs.track;
        if (!track) return;
        const card = track.querySelector('[data-tour]:not(.hidden)');
        const gap = window.innerWidth >= 1024 ? 28 : 20;
        const step = card ? card.getBoundingClientRect().width + gap : 360;
        track.scrollBy({ left: dir * step, behavior: 'smooth' });
    },
    scrollToDot(i) {
        const track = this.$refs.track;
        if (!track || this.dotCount < 2) return;
        const max = Math.max(0, track.scrollWidth - track.clientWidth);
        track.scrollTo({ left: (i / (this.dotCount - 1)) * max, behavior: 'smooth' });
    },
    reset() { this.destination = ''; this.category = ''; this.price = ''; this.apply(); },
}));

Alpine.data('gallery', (images = []) => ({
    images,
    active: 0,
    open: false,
    show(i) { this.active = i; this.open = true; document.documentElement.classList.add('overflow-hidden'); },
    close() { this.open = false; document.documentElement.classList.remove('overflow-hidden'); },
    next() { this.active = (this.active + 1) % this.images.length; },
    prev() { this.active = (this.active - 1 + this.images.length) % this.images.length; },
}));

Alpine.data('carousel', () => ({
    scrollBy(dir) {
        const track = this.$refs.track;
        const card = track.firstElementChild;
        const step = card ? card.getBoundingClientRect().width + 24 : 360;
        track.scrollBy({ left: dir * step, behavior: 'smooth' });
    },
}));

Alpine.data('cookieNotice', () => ({
    show: false,
    init() { this.show = !localStorage.getItem('bpt_cookie_ok'); },
    accept() { localStorage.setItem('bpt_cookie_ok', '1'); this.show = false; },
}));

Alpine.data('toast', (message = '') => ({
    show: !!message,
    init() { if (this.show) setTimeout(() => (this.show = false), 7000); },
}));

Alpine.data('flightForm', (type = 'return') => ({ type }));

Alpine.start();
renderIcons();

/* ---------------------------------------------------------------------------
   Motion
--------------------------------------------------------------------------- */
function splitText(el) {
    if (el.classList.contains('is-split')) return [];
    const label = el.textContent.trim();
    el.setAttribute('aria-label', label);
    const words = [];
    const walk = (node) => {
        [...node.childNodes].forEach((child) => {
            if (child.nodeType === 3) {
                const frag = document.createDocumentFragment();
                child.textContent.split(/(\s+)/).forEach((part) => {
                    if (!part) return;
                    if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(' ')); return; }
                    const wrap = document.createElement('span');
                    wrap.className = 'split-line';
                    wrap.setAttribute('aria-hidden', 'true');
                    const inner = document.createElement('span');
                    inner.className = 'split-word';
                    inner.textContent = part;
                    wrap.appendChild(inner);
                    frag.appendChild(wrap);
                    words.push(inner);
                });
                child.replaceWith(frag);
            } else if (child.nodeType === 1 && child.tagName !== 'BR') {
                walk(child);
            }
        });
    };
    walk(el);
    el.classList.add('is-split');
    return words;
}

function initMotion() {
    if (reduceMotion) {
        root.classList.remove('js-anim');
        document.querySelectorAll('[data-counter]').forEach((el) => {
            el.textContent = Number(el.dataset.counter).toLocaleString('en-US');
        });
        return;
    }

    // Smooth scrolling
    const lenis = new Lenis({ duration: 1.15, easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)), smoothWheel: true });
    window.__lenis = lenis;
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);

    document.querySelectorAll('a[href^="#"]').forEach((a) => {
        a.addEventListener('click', (e) => {
            const id = a.getAttribute('href');
            if (id.length < 2) return;
            const target = document.querySelector(id);
            if (target) { e.preventDefault(); lenis.scrollTo(target, { offset: -90 }); }
        });
    });

    // Text reveal
    document.querySelectorAll('[data-split]').forEach((el) => {
        const words = splitText(el);
        if (!words.length) return;
        const inHero = !!el.closest('[data-hero]');
        gsap.set(words, { yPercent: 115, rotate: 3 });
        const tween = { yPercent: 0, rotate: 0, duration: 1.1, ease: 'expo.out', stagger: 0.055, clearProps: 'transform,will-change' };
        if (inHero) {
            gsap.to(words, { ...tween, delay: window.__heroDelay ?? 0.35 });
        } else {
            ScrollTrigger.create({ trigger: el, start: 'top 92%', once: true, onEnter: () => gsap.to(words, tween) });
        }
    });

    // Block reveals
    const revealEl = (targets, opts = {}) => {
        const list = (targets instanceof NodeList || Array.isArray(targets) ? [...targets] : [targets])
            .filter((n) => n && !n.classList.contains('is-revealed') && !n.dataset.revealing);
        if (!list.length) return;
        list.forEach((n) => { n.dataset.revealing = '1'; });
        gsap.to(list, {
            opacity: 1, x: 0, y: 0, scale: 1, duration: 1.05, ease: 'expo.out',
            ...opts,
            onComplete: () => {
                list.forEach((n) => {
                    n.classList.add('is-revealed');
                    delete n.dataset.revealing;
                });
                gsap.set(list, { clearProps: 'transform,opacity,will-change' });
            },
        });
    };

    const staggerParents = new Set();
    document.querySelectorAll('[data-stagger]').forEach((p) => staggerParents.add(p));
    document.querySelectorAll('[data-reveal]').forEach((el) => {
        if (el.closest('[data-stagger]')) return;
        const delay = parseFloat(el.dataset.delay || '0');
        if (el.closest('[data-hero]')) {
            revealEl(el, { duration: 1.1, delay: (window.__heroDelay ?? 0.35) + delay });
            return;
        }
        ScrollTrigger.create({ trigger: el, start: 'top 95%', once: true, onEnter: () => revealEl(el, { delay }) });
    });
    staggerParents.forEach((parent) => {
        const kids = parent.querySelectorAll('[data-reveal]');
        if (!kids.length) return;
        ScrollTrigger.create({
            trigger: parent, start: 'top 94%', once: true,
            onEnter: () => revealEl(kids, { duration: 1, stagger: 0.08 }),
        });
    });

    // Safety net: ensure any [data-reveal] entering viewport via fast scroll or resize is revealed
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const target = entry.target;
                io.unobserve(target);
                if (!target.classList.contains('is-revealed') && !target.dataset.revealing) {
                    revealEl(target, { duration: 0.8 });
                }
            });
        }, { threshold: 0.02, rootMargin: '0px 0px -10px 0px' });
        document.querySelectorAll('[data-reveal]').forEach((el) => {
            if (!el.closest('[data-hero]')) io.observe(el);
        });
    }

    // Parallax imagery
    document.querySelectorAll('[data-parallax]').forEach((el) => {
        const img = el.querySelector('img') || el.firstElementChild;
        if (!img) return;
        const amount = parseFloat(el.dataset.parallax) || 12;
        gsap.fromTo(img, { yPercent: -amount }, {
            yPercent: amount, ease: 'none',
            scrollTrigger: { trigger: el, start: 'top bottom', end: 'bottom top', scrub: true },
        });
    });

    // Floating drift on scroll
    document.querySelectorAll('[data-drift]').forEach((el) => {
        const d = parseFloat(el.dataset.drift) || 60;
        gsap.to(el, { y: -d, ease: 'none', scrollTrigger: { trigger: el, start: 'top bottom', end: 'bottom top', scrub: 1 } });
    });

    // Counters
    document.querySelectorAll('[data-counter]').forEach((el) => {
        const end = parseFloat(el.dataset.counter) || 0;
        const state = { v: 0 };
        el.textContent = '0';
        ScrollTrigger.create({
            trigger: el, start: 'top 92%', once: true,
            onEnter: () => gsap.to(state, {
                v: end, duration: 2.4, ease: 'power3.out',
                onUpdate: () => { el.textContent = Math.round(state.v).toLocaleString('en-US'); },
            }),
        });
    });

    // Magnetic buttons (desktop pointers only)
    if (finePointer) {
        document.querySelectorAll('[data-magnetic]').forEach((el) => {
            const strength = 0.25;
            el.addEventListener('mousemove', (e) => {
                const r = el.getBoundingClientRect();
                gsap.to(el, { x: (e.clientX - r.left - r.width / 2) * strength, y: (e.clientY - r.top - r.height / 2) * strength, duration: 0.5, ease: 'power3.out' });
            });
            el.addEventListener('mouseleave', () => gsap.to(el, { x: 0, y: 0, duration: 0.8, ease: 'elastic.out(1, 0.4)' }));
        });
    }

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(() => ScrollTrigger.refresh());
    }
    window.addEventListener('load', () => ScrollTrigger.refresh());
}

/* ---------------------------------------------------------------------------
   Page transitions & preloader
--------------------------------------------------------------------------- */
function pageTransitions() {
    const curtain = document.getElementById('curtain');
    const preloader = document.getElementById('preloader');

    const reveal = () => {
        root.classList.remove('show-preloader');
        if (reduceMotion || !curtain) { root.classList.remove('pt-entering'); return; }
        if (root.classList.contains('pt-entering')) {
            gsap.fromTo(curtain, { yPercent: 0 }, {
                yPercent: -100, duration: 0.55, ease: 'expo.inOut', delay: 0.02,
                onComplete: () => { root.classList.remove('pt-entering'); gsap.set(curtain, { clearProps: 'all' }); },
            });
        }
    };

    if (preloader && root.classList.contains('show-preloader') && !reduceMotion) {
        const bar = preloader.querySelector('[data-bar]');
        const logo = preloader.querySelector('[data-logo]');
        const pct = preloader.querySelector('[data-pct]');
        const topShutter = preloader.querySelector('[data-shutter-top]');
        const bottomShutter = preloader.querySelector('[data-shutter-bottom]');
        const horizon = preloader.querySelector('[data-horizon]');
        const progress = { v: 0 };

        const tl = gsap.timeline({
            onComplete: () => {
                root.classList.remove('show-preloader');
                preloader.remove();
            },
        });

        tl.fromTo(logo, { opacity: 0, scale: 0.86, y: 12 }, { opacity: 1, scale: 1, y: 0, duration: 0.32, ease: 'back.out(1.6)' }, 0)
            .fromTo(bar, { scaleX: 0 }, { scaleX: 1, duration: 0.5, ease: 'power3.out', transformOrigin: 'left center' }, 0.04)
            .to(progress, {
                v: 100, duration: 0.5, ease: 'power3.out',
                onUpdate: () => { if (pct) pct.textContent = Math.round(progress.v) + '%'; },
            }, 0.04)
            .to(logo, { opacity: 0, scale: 1.06, duration: 0.2, ease: 'power2.in' }, 0.52)
            .to(horizon, { scaleX: 1.2, opacity: 0, duration: 0.32, ease: 'power2.out' }, 0.54)
            .to(topShutter, { yPercent: -102, duration: 0.46, ease: 'expo.inOut' }, 0.56)
            .to(bottomShutter, { yPercent: 102, duration: 0.46, ease: 'expo.inOut' }, 0.56);

        window.__heroDelay = 0.68;
        sessionStorage.setItem('bpt_seen', '1');
    } else {
        window.__heroDelay = 0.35;
        reveal();
    }

    document.addEventListener('click', (e) => {
        const a = e.target.closest('a');
        if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        if (a.target && a.target !== '_self') return;
        if (a.hasAttribute('download') || a.dataset.noTransition !== undefined) return;
        const url = new URL(a.href, location.href);
        if (url.origin !== location.origin) return;
        if (url.pathname === location.pathname && url.search === location.search) return;
        const base = root.dataset.base || '';
        const relPath = base && url.pathname.startsWith(base) ? (url.pathname.slice(base.length) || '/') : url.pathname;
        if (relPath.startsWith('/admin') || relPath.startsWith('/storage') || relPath.startsWith('/media')) return;
        if (reduceMotion || !curtain) return;
        e.preventDefault();
        sessionStorage.setItem('bpt_pt', '1');
        gsap.set(curtain, { visibility: 'visible', yPercent: 100 });
        gsap.to(curtain, { yPercent: 0, duration: 0.65, ease: 'expo.inOut', onComplete: () => { location.href = url.href; } });
    });

    window.addEventListener('pageshow', (e) => {
        if (e.persisted && curtain) { gsap.set(curtain, { clearProps: 'all' }); root.classList.remove('pt-entering'); }
    });
}

pageTransitions();
initMotion();

// Signal to the inline fail-safe that the animation layer booted.
window.__appReady = true;

// Re-render icons for content injected by Alpine after first paint.
document.addEventListener('alpine:initialized', () => renderIcons());
window.renderIcons = renderIcons;
