import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('heroSlider', (totalSlides = 1, intervalMs = 6000) => ({
    active: 0,
    total: totalSlides,
    timer: null,
    init() {
        if (this.total <= 1) {
            return;
        }
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!prefersReducedMotion) {
            this.startAutoplay();
        }
    },
    startAutoplay() {
        this.stopAutoplay();
        this.timer = setInterval(() => {
            this.next();
        }, intervalMs);
    },
    stopAutoplay() {
        if (this.timer) {
            clearInterval(this.timer);
            this.timer = null;
        }
    },
    next() {
        this.active = (this.active + 1) % this.total;
    },
    prev() {
        this.active = (this.active - 1 + this.total) % this.total;
    },
    goTo(index) {
        if (index >= 0 && index < this.total) {
            this.active = index;
        }
    },
}));

Alpine.start();
