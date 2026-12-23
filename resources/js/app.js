import Alpine from 'alpinejs';
import './navigation';

window.Alpine = Alpine;

/**
 * Animación de aparición al hacer scroll (.reveal).
 */
function initReveal() {
    const items = document.querySelectorAll('.reveal:not(.is-visible)');

    if (!('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    items.forEach((el) => observer.observe(el));
}

/**
 * Contador animado: <span data-count="120" data-suffix="+">0</span>
 */
function initCounters() {
    const counters = document.querySelectorAll('[data-count]:not([data-counted])');

    const run = (el) => {
        const target = parseFloat(el.dataset.count);
        const decimals = (el.dataset.count.split('.')[1] || '').length;
        const duration = 1600;
        el.dataset.counted = '1';
        const start = performance.now();
        el.textContent = (0).toFixed(decimals);

        const tick = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = (target * eased).toFixed(decimals);

            if (progress < 1) {
                requestAnimationFrame(tick);
            }
        };

        requestAnimationFrame(tick);
    };

    if (!('IntersectionObserver' in window)) {
        counters.forEach((el) => { el.textContent = el.dataset.count; });
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                run(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach((el) => observer.observe(el));
}

/**
 * Cotizador por pasos.
 */
Alpine.data('quoteWizard', (initial = {}) => ({
    step: initial.step || 1,
    total: 3,
    form: Object.assign({
        service: '',
        origin: '',
        destination: '',
        cargo_type: '',
        weight: '',
        volume: '',
        pickup_date: '',
        name: '',
        company: '',
        email: '',
        phone: '',
        message: '',
    }, initial.form || {}),
    errors: {},

    validate(step) {
        this.errors = {};
        const required = {
            1: ['service'],
            2: ['origin', 'destination'],
            3: ['name', 'email', 'phone'],
        }[step] || [];

        required.forEach((field) => {
            if (!String(this.form[field] || '').trim()) {
                this.errors[field] = 'Este campo es obligatorio.';
            }
        });

        if (step === 3 && this.form.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.email)) {
            this.errors.email = 'Ingresa un correo válido.';
        }

        return Object.keys(this.errors).length === 0;
    },

    next() {
        if (this.validate(this.step) && this.step < this.total) {
            this.step++;
            this.$nextTick(() => this.$refs.wizard?.scrollIntoView({ behavior: 'smooth', block: 'start' }));
        }
    },

    prev() {
        if (this.step > 1) {
            this.step--;
        }
    },

    submit(event) {
        if (!this.validate(3)) {
            event.preventDefault();
        }
    },
}));

/**
 * Carrusel simple para el hero.
 */
Alpine.data('slider', (count = 1, interval = 6000) => ({
    current: 0,
    count,
    timer: null,
    init() {
        if (this.count > 1) {
            this.timer = setInterval(() => this.next(), interval);
        }
    },
    destroy() {
        clearInterval(this.timer);
    },
    next() {
        this.current = (this.current + 1) % this.count;
    },
    prev() {
        this.current = (this.current - 1 + this.count) % this.count;
    },
    touchX: null,
    touchStart(e) {
        this.touchX = e.touches[0].clientX;
    },
    touchEnd(e) {
        if (this.touchX === null) return;
        const dx = e.changedTouches[0].clientX - this.touchX;
        this.touchX = null;
        if (Math.abs(dx) > 50) {
            dx < 0 ? this.next() : this.prev();
            this.destroy();
            this.init();
        }
    },
    go(i) {
        this.current = i;
        this.destroy();
        this.init();
    },
}));

/**
 * Mapa de rutas: filtros y fichas de cada ciudad.
 */
Alpine.data('routeMap', () => ({
    filter: 'all',
    active: null,
    pinned: false,
    highlight(group) {
        return this.filter === 'all' || this.filter === group;
    },
    layer(group) {
        return this.highlight(group) ? 'opacity-100' : 'opacity-[0.12]';
    },
    cityLayer(group) {
        return this.highlight(group) ? 'opacity-100' : 'opacity-25';
    },
    show(info) {
        if (!this.pinned) this.active = info;
    },
    hide() {
        if (!this.pinned) this.active = null;
    },
    toggle(info) {
        const same = this.pinned && this.active?.name === info.name;
        this.pinned = !same;
        this.active = same ? null : info;
    },
}));

/**
 * Visor de imágenes (galería).
 */
Alpine.data('lightbox', (images = []) => ({
    images,
    open: false,
    index: 0,
    show(i) {
        this.index = i;
        this.open = true;
        document.body.classList.add('overflow-hidden');
    },
    close() {
        this.open = false;
        document.body.classList.remove('overflow-hidden');
    },
    next() {
        this.index = (this.index + 1) % this.images.length;
    },
    prev() {
        this.index = (this.index - 1 + this.images.length) % this.images.length;
    },
    touchX: null,
    touchStart(e) {
        this.touchX = e.touches[0].clientX;
    },
    touchEnd(e) {
        if (this.touchX === null) return;
        const dx = e.changedTouches[0].clientX - this.touchX;
        this.touchX = null;
        if (Math.abs(dx) > 50) {
            dx < 0 ? this.next() : this.prev();
        }
    },
}));

function initPage() {
    initReveal();
    initCounters();
}

document.addEventListener('DOMContentLoaded', initPage);
// Al cambiar de página sin recargar, se activan las animaciones del contenido nuevo.
document.addEventListener('nav-load', () => requestAnimationFrame(initPage));

Alpine.start();
