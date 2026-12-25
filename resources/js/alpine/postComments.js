import Alpine from 'alpinejs';

Alpine.data('postComments', () => ({
    open: false,

    toggle() {
        this.open = !this.open;
    },
}));
