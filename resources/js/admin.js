/* Shamh dashboard — Alpine stores (Alpine ships with Livewire). */
document.addEventListener('alpine:init', () => {
    const Alpine = window.Alpine;
    const csrf = () => document.querySelector('meta[name=csrf-token]')?.content;

    Alpine.store('ui', {
        nav: false,
        toggleCompact() {
            const on = document.documentElement.classList.toggle('sb-compact');
            localStorage.setItem('shamh-sidebar', on ? 'compact' : 'full');
        },
    });

    Alpine.store('theme', {
        dark: document.documentElement.dataset.theme === 'dark',
        toggle() {
            this.dark = !this.dark;
            const theme = this.dark ? 'dark' : 'light';
            document.documentElement.dataset.theme = theme;
            localStorage.setItem('shamh-theme', theme);
            fetch(document.body.dataset.themeUrl || '/dashboard/theme', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf(), 'Accept': 'application/json' },
                body: JSON.stringify({ theme }),
            }).catch(() => {});
        },
    });

    let seq = 0;
    Alpine.store('toasts', {
        items: [],
        add(type, message, timeout = 4000) {
            const t = { id: ++seq, type: ['success', 'error', 'warning', 'info'].includes(type) ? type : 'info', message, show: true };
            this.items.push(t);
            if (this.items.length > 4) this.items.shift();
            setTimeout(() => this.remove(t.id), timeout);
        },
        remove(id) {
            const t = this.items.find((i) => i.id === id);
            if (!t) return;
            t.show = false;
            setTimeout(() => { this.items = this.items.filter((i) => i.id !== id); }, 250);
        },
    });

    Alpine.store('confirm', {
        open: false, title: '', body: '', confirm: '', danger: true, _cb: null,
        ask({ title, body = '', confirm, danger = true }, cb) {
            Object.assign(this, { title, body, confirm, danger, _cb: cb, open: true });
        },
        accept() { const cb = this._cb; this.cancel(); cb && cb(); },
        cancel() { this.open = false; this._cb = null; },
    });

    // Warn before leaving a form with unsaved changes: <form x-data="dirty"> … $dispatch('saved') resets.
    Alpine.data('dirty', () => ({
        dirty: false,
        init() {
            this.$el.addEventListener('input', () => { this.dirty = true; });
            this.$el.addEventListener('change', () => { this.dirty = true; });
            window.addEventListener('saved', () => { this.dirty = false; });
            window.addEventListener('beforeunload', (e) => { if (this.dirty) { e.preventDefault(); e.returnValue = ''; } });
        },
    }));
});

window.addEventListener('toast', (e) => {
    const d = Array.isArray(e.detail) ? e.detail[0] : e.detail;
    window.Alpine?.store('toasts').add(d.type, d.message);
});
