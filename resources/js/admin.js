// Admin dashboard behaviour. Loaded on every page but only acts on admin markup.
export function initAdmin(bootstrap) {
    if (!document.body.classList.contains('admin-body')) return;

    // Flash toasts
    document.querySelectorAll('[data-admin-toast]').forEach((el) =>
        bootstrap.Toast.getOrCreateInstance(el, { delay: 4500 }).show()
    );

    // Shared delete confirmation: <form data-confirm="message">
    const modalEl = document.getElementById('confirmModal');
    if (modalEl) {
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        const text = modalEl.querySelector('[data-confirm-text]');
        let pending = null;

        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (!(form instanceof HTMLFormElement) || !form.dataset.confirm || form.dataset.confirmed) return;
            e.preventDefault();
            pending = form;
            text.textContent = form.dataset.confirm;
            modal.show();
        });

        modalEl.querySelector('[data-confirm-ok]').addEventListener('click', () => {
            if (!pending) return;
            pending.dataset.confirmed = '1';
            pending.submit();
        });
        modalEl.addEventListener('hidden.bs.modal', () => (pending = null));
    }

    // Image fields: live preview + drag & drop
    document.querySelectorAll('[data-image-field]').forEach((field) => {
        const input = field.querySelector('[data-input]');
        const zone = field.querySelector('.admin-dropzone');
        const preview = field.querySelector('[data-preview]');
        const remove = field.querySelector('[data-remove]');
        const original = preview.getAttribute('src');

        const show = (src) => {
            preview.hidden = !src;
            if (src) preview.src = src;
            zone.classList.toggle('has-image', !!src);
        };

        input.addEventListener('change', () => {
            const file = input.files[0];
            if (file) {
                show(URL.createObjectURL(file));
                if (remove) remove.checked = false;
            }
        });
        remove?.addEventListener('change', () => show(remove.checked ? null : original));

        ['dragenter', 'dragover'].forEach((type) =>
            zone.addEventListener(type, (e) => { e.preventDefault(); zone.classList.add('is-dragging'); })
        );
        ['dragleave', 'drop'].forEach((type) =>
            zone.addEventListener(type, () => zone.classList.remove('is-dragging'))
        );
        zone.addEventListener('drop', (e) => {
            e.preventDefault();
            if (!e.dataTransfer.files.length) return;
            input.files = e.dataTransfer.files;
            input.dispatchEvent(new Event('change'));
        });
    });

    // Character counters on fields with maxlength
    document.querySelectorAll('[data-counter][maxlength]').forEach((el) => {
        const out = document.createElement('div');
        out.className = 'admin-counter';
        out.setAttribute('aria-live', 'polite');
        el.after(out);
        const update = () => (out.textContent = `${el.value.length} / ${el.maxLength}`);
        el.addEventListener('input', update);
        update();
    });

    // Word count + reading time for the post body
    document.querySelectorAll('[data-word-count]').forEach((out) => {
        const el = document.getElementById(out.dataset.wordCount);
        const update = () => {
            const words = el.value.trim() ? el.value.trim().split(/\s+/).length : 0;
            out.textContent = `${words.toLocaleString()} words · ${Math.max(1, Math.round(words / 200))} min read`;
        };
        el.addEventListener('input', update);
        update();
    });

    // Slug follows the title until edited by hand (or when editing an existing post)
    const slugSource = document.querySelector('[data-slug-source]');
    const slugTarget = document.querySelector('[data-slug-target]');
    if (slugSource && slugTarget) {
        let locked = slugTarget.hasAttribute('data-slug-locked') || slugTarget.value !== '';
        const slugify = (s) => s.toLowerCase().normalize('NFKD').replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
        slugSource.addEventListener('input', () => { if (!locked) slugTarget.value = slugify(slugSource.value); });
        slugTarget.addEventListener('input', () => (locked = slugTarget.value !== ''));
    }

    // Live YouTube preview on the video form
    const urlInput = document.querySelector('[data-video-url]');
    const previewBox = document.querySelector('[data-video-preview]');
    if (urlInput && previewBox) {
        const frame = previewBox.querySelector('iframe');
        const re = /(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/;
        urlInput.addEventListener('change', () => {
            const id = urlInput.value.match(re)?.[1];
            previewBox.hidden = !id;
            if (id) frame.src = `https://www.youtube-nocookie.com/embed/${id}`;
        });
    }

    // Show/hide password
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        const input = document.getElementById(btn.dataset.togglePassword);
        btn.addEventListener('click', () => {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
            btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
    });

    // Chart tooltips: hover or keyboard focus on a column
    document.querySelectorAll('.admin-chart').forEach((chart) => {
        const tip = chart.querySelector('.chart-tooltip');
        const value = tip.querySelector('[data-tip-value]');
        const label = tip.querySelector('[data-tip-label]');

        const show = (col) => {
            value.textContent = col.dataset.tipValue;
            label.textContent = col.dataset.tipLabel;
            const bar = (col.querySelector('.chart-bar') || col.querySelector('.chart-hit')).getBoundingClientRect();
            const box = chart.getBoundingClientRect();
            const top = col.querySelector('.chart-bar') ? bar.top : bar.bottom - 28;
            tip.style.left = `${bar.left + bar.width / 2 - box.left}px`;
            tip.style.top = `${top - box.top}px`;
            tip.hidden = false;
        };
        const hide = () => (tip.hidden = true);

        chart.querySelectorAll('.chart-col').forEach((col) => {
            col.addEventListener('pointerenter', () => show(col));
            col.addEventListener('focus', () => show(col));
            col.addEventListener('pointerleave', hide);
            col.addEventListener('blur', hide);
        });
    });
}
