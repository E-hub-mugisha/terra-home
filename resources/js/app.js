import './bootstrap';
import * as bootstrap from 'bootstrap';
import 'bootstrap-icons/font/bootstrap-icons.css';
import { initAdmin } from './admin';
import { initSiteMedia } from './site-media';

window.bootstrap = bootstrap;

document.addEventListener('DOMContentLoaded', () => {
    initAdmin(bootstrap);
    initSiteMedia(bootstrap);

    // Re-open a modal after a failed submit (e.g. wrong password on account deletion)
    document.querySelectorAll('.modal[data-show-on-load]').forEach((el) =>
        bootstrap.Modal.getOrCreateInstance(el).show()
    );

    // "Saved." flash messages fade out after 2s
    document.querySelectorAll('[data-autohide]').forEach((el) =>
        setTimeout(() => el.classList.add('d-none'), 2000)
    );

    // Header: transparent over the dark hero, solid once the page scrolls.
    const header = document.querySelector('[data-site-header]');
    if (header) {
        const onScroll = () => header.classList.toggle('is-solid', window.scrollY > 40);
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    // Reveal-on-scroll and animated stats
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduce || !('IntersectionObserver' in window)) return;

    const targets = document.querySelectorAll('[data-reveal]');
    targets.forEach((el) => el.classList.add('reveal'));
    const io = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
            if (e.isIntersecting) {
                e.target.classList.add('visible');
                io.unobserve(e.target);
            }
        });
    }, { threshold: 0, rootMargin: '0px 0px -10% 0px' });
    targets.forEach((el) => io.observe(el));

    const co = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
            if (!e.isIntersecting) return;
            const el = e.target;
            const target = Number(el.dataset.count);
            const suffix = el.dataset.suffix || '';
            const start = performance.now();
            const tick = (now) => {
                const p = Math.min((now - start) / 1400, 1);
                el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3))) + suffix;
                if (p < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
            co.unobserve(el);
        });
    }, { threshold: 0.5 });
    document.querySelectorAll('[data-count]').forEach((el) => co.observe(el));
});
