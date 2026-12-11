// Public-site media: hero background video, video lightbox, copy-link buttons.

const prefersReducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const saveData = () => navigator.connection?.saveData === true;

// Send play/pause to a YouTube (enablejsapi=1) or Vimeo player iframe.
function control(iframe, action) {
    if (!iframe?.contentWindow) return;
    if (iframe.src.includes('vimeo')) {
        iframe.contentWindow.postMessage({ method: action }, '*');
    } else {
        iframe.contentWindow.postMessage(JSON.stringify({ event: 'command', func: `${action}Video`, args: [] }), '*');
    }
}

// Calls back once a YouTube (enablejsapi=1) or Vimeo iframe reports it is playing.
// If it never does (embedding disabled, blocked, offline) the poster stays.
function onPlayerPlaying(iframe, callback) {
    const isVimeo = iframe.src.includes('vimeo');
    let done = false;
    window.addEventListener('message', (e) => {
        if (done || e.source !== iframe.contentWindow) return;
        let data = e.data;
        try { data = typeof data === 'string' ? JSON.parse(data) : data; } catch { return; }
        const ytPlaying = data?.event === 'onStateChange' ? data.info === 1 : data?.info?.playerState === 1;
        const vimeoPlaying = data?.event === 'play' || data?.event === 'playProgress';
        if (ytPlaying || vimeoPlaying) { done = true; callback(); }
    });
    iframe.addEventListener('load', () => {
        if (isVimeo) {
            iframe.contentWindow.postMessage({ method: 'addEventListener', value: 'play' }, '*');
        } else {
            iframe.contentWindow.postMessage(JSON.stringify({ event: 'listening', id: 'player', channel: 'widget' }), '*');
        }
    });
}

function initHeroVideo() {
    const holder = document.querySelector('[data-hero-video]');
    if (!holder) return null;

    // Keep the photo on phones, for reduced motion, and in data-saver mode.
    const wide = window.matchMedia('(min-width: 768px)');
    if (!wide.matches || prefersReducedMotion() || saveData()) return null;

    const hero = holder.closest('.hero');
    const toggle = hero.querySelector('[data-hero-video-toggle]');
    const iframe = document.createElement('iframe');
    iframe.src = holder.dataset.heroVideo;
    iframe.title = 'Background video';
    iframe.tabIndex = -1;
    iframe.setAttribute('allow', 'autoplay; encrypted-media');
    iframe.setAttribute('aria-hidden', 'true');
    holder.appendChild(iframe);

    // Fade the video in only once the player reports it is really playing.
    // If it never does (embedding disabled, blocked, offline) the photo stays.
    const reveal = () => {
        if (hero.classList.contains('is-playing')) return;
        hero.classList.add('is-playing');
        if (toggle) toggle.hidden = false;
    };
    onPlayerPlaying(iframe, () => setTimeout(reveal, 600));

    let paused = false;
    const setPaused = (value) => {
        paused = value;
        control(iframe, paused ? 'pause' : 'play');
        hero.classList.toggle('is-paused', paused);
        if (toggle) {
            toggle.setAttribute('aria-pressed', String(paused));
            toggle.querySelector('i').className = paused ? 'bi bi-play-fill' : 'bi bi-pause-fill';
            toggle.querySelector('.visually-hidden').textContent = paused ? 'Play background video' : 'Pause background video';
        }
    };
    toggle?.addEventListener('click', () => setPaused(!paused));

    // Don't burn CPU/data when the hero is off screen.
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            if (!paused) control(iframe, entry.isIntersecting ? 'play' : 'pause');
        }, { threshold: 0.05 }).observe(hero);
    }

    return { pause: () => control(iframe, 'pause'), resume: () => !paused && control(iframe, 'play') };
}

function initVideoModal(bootstrap, hero) {
    const modalEl = document.getElementById('videoModal');
    if (!modalEl) return;

    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    const frame = modalEl.querySelector('iframe');
    const title = modalEl.querySelector('.video-modal-title');

    document.addEventListener('click', (e) => {
        const trigger = e.target.closest('[data-video-src]');
        if (!trigger) return;
        e.preventDefault();
        const src = trigger.dataset.videoSrc;
        frame.src = src + (src.includes('?') ? '&' : '?') + 'autoplay=1';
        frame.title = trigger.dataset.videoTitle || 'Video player';
        title.textContent = trigger.dataset.videoTitle || 'Video';
        hero?.pause();
        document.body.classList.add('video-modal-open');
        modal.show();
    });

    // Stop playback when the lightbox closes.
    modalEl.addEventListener('hidden.bs.modal', () => {
        frame.src = 'about:blank';
        document.body.classList.remove('video-modal-open');
        hero?.resume();
    });
}

function initCopyLinks() {
    document.querySelectorAll('[data-copy-link]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(btn.dataset.copyLink);
                const icon = btn.querySelector('i');
                icon.className = 'bi bi-check2';
                btn.setAttribute('aria-label', 'Link copied');
                setTimeout(() => { icon.className = 'bi bi-link-45deg'; btn.setAttribute('aria-label', 'Copy link'); }, 2000);
            } catch {
                window.prompt('Copy this link:', btn.dataset.copyLink);
            }
        });
    });
}

// Hero search tabs: each tab points the form at a different Terra service.
function initSearchTabs() {
    document.querySelectorAll('[data-search-tabs]').forEach((box) => {
        const form = box.querySelector('form');
        const input = form.querySelector('input');
        const tabs = box.querySelectorAll('[role="tab"]');
        tabs.forEach((tab) => tab.addEventListener('click', () => {
            tabs.forEach((t) => { t.classList.toggle('active', t === tab); t.setAttribute('aria-selected', String(t === tab)); });
            form.action = tab.dataset.action;
            input.placeholder = tab.dataset.placeholder;
            input.focus();
        }));
    });
}

export function initSiteMedia(bootstrap) {
    initSearchTabs();
    const hero = initHeroVideo();
    initVideoModal(bootstrap, hero);
    initVideoShowcase(hero);
    initCopyLinks();
}

// Home video section: plays inline in the large player; the playlist swaps videos in.
function initVideoShowcase(hero) {
    const root = document.querySelector('[data-video-showcase]');
    if (!root) return;

    const stage = root.querySelector('[data-showcase-stage]');
    const screen = stage.querySelector('.showcase-screen');
    const poster = stage.querySelector('[data-showcase-poster]');
    const play = stage.querySelector('[data-showcase-play]');
    const title = stage.querySelector('[data-showcase-title]');
    const text = stage.querySelector('[data-showcase-text]');
    const num = stage.querySelector('[data-showcase-num]');
    const items = [...root.querySelectorAll('[data-showcase-item]')];
    let frame = null;

    // YouTube has no HD still for some videos and serves a 120px placeholder instead.
    const usePosterFallback = () => {
        const fallback = poster.dataset.fallback;
        if (fallback && poster.src !== fallback) poster.src = fallback;
    };
    poster.addEventListener('load', () => { if (poster.naturalWidth <= 120) usePosterFallback(); });
    poster.addEventListener('error', usePosterFallback);
    if (poster.complete && poster.naturalWidth > 0 && poster.naturalWidth <= 120) usePosterFallback();

    const start = () => {
        const src = play.dataset.src;
        if (!src) {
            window.open(play.dataset.url, '_blank', 'noopener');
            return;
        }
        if (!frame) {
            frame = document.createElement('iframe');
            frame.className = 'showcase-frame';
            frame.setAttribute('allow', 'autoplay; encrypted-media; picture-in-picture; fullscreen');
            frame.setAttribute('allowfullscreen', '');
            screen.appendChild(frame);
        }
        frame.title = title.textContent;
        frame.src = src;
        stage.classList.add('is-playing');
        hero?.pause();
        frame.focus();
    };

    const stop = () => {
        if (frame) { frame.remove(); frame = null; }
        stage.classList.remove('is-playing');
    };

    play.addEventListener('click', start);

    items.forEach((item) => item.addEventListener('click', () => {
        if (!item.dataset.src) {
            window.open(item.dataset.url, '_blank', 'noopener');
            return;
        }
        const wasPlaying = stage.classList.contains('is-playing');
        items.forEach((i) => {
            i.classList.toggle('is-active', i === item);
            if (i === item) i.setAttribute('aria-current', 'true'); else i.removeAttribute('aria-current');
        });

        play.dataset.src = item.dataset.src;
        play.dataset.url = item.dataset.url;
        play.setAttribute('aria-label', `Play video: ${item.dataset.title}`);
        poster.dataset.fallback = item.dataset.fallback || '';
        poster.hidden = !item.dataset.poster;
        if (item.dataset.poster) poster.src = item.dataset.poster;
        title.textContent = item.dataset.title;
        text.textContent = item.dataset.text;
        text.hidden = !item.dataset.text;
        if (num) num.textContent = item.dataset.index;

        // Keep playing if a video was already on: picking from the list means "watch this".
        if (wasPlaying) start(); else stop();

        // On phones the player is above the list: bring it back into view.
        if (window.matchMedia('(max-width: 991.98px)').matches) {
            stage.scrollIntoView({ behavior: prefersReducedMotion() ? 'auto' : 'smooth', block: 'start' });
        }
    }));
}
