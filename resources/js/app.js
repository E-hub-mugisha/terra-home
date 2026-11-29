import './bootstrap';
import * as bootstrap from 'bootstrap';
import 'bootstrap-icons/font/bootstrap-icons.css';

window.bootstrap = bootstrap;

document.addEventListener('DOMContentLoaded', () => {
    // Re-open a modal after a failed submit (e.g. wrong password on account deletion)
    document.querySelectorAll('.modal[data-show-on-load]').forEach((el) =>
        bootstrap.Modal.getOrCreateInstance(el).show()
    );

    // "Saved." flash messages fade out after 2s
    document.querySelectorAll('[data-autohide]').forEach((el) =>
        setTimeout(() => el.classList.add('d-none'), 2000)
    );

    // Transparent navbar on the landing page that turns solid on scroll / when the menu opens
    const nav = document.querySelector('.terra-navbar');
    if (nav) {
        const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 40);
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        const collapse = document.getElementById('terraNav');
        if (collapse) {
            collapse.addEventListener('show.bs.collapse', () => nav.classList.add('menu-open'));
            collapse.addEventListener('hidden.bs.collapse', () => nav.classList.remove('menu-open'));
            collapse.querySelectorAll('a.nav-link[href^="#"]').forEach((a) =>
                a.addEventListener('click', () => bootstrap.Collapse.getOrCreateInstance(collapse).hide())
            );
        }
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
    }, { threshold: 0.15 });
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
