import Alpine from 'alpinejs';

Alpine.data('navDropdown', () => ({
    open: false,

    toggle() {
        this.open = !this.open;
    },

    close() {
        this.open = false;
    },
}));
