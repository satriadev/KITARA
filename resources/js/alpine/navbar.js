import Alpine from 'alpinejs';

Alpine.data('navbar', () => ({
    open: false,
    scrolled: false,

    init() {
        this.updateScroll();
    },

    updateScroll() {
        this.scrolled = window.scrollY > 0;
    },

    toggle() {
        this.open = !this.open;
    },

    close() {
        this.open = false;
    },
}));
