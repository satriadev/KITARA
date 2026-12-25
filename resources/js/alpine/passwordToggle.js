import Alpine from 'alpinejs';

Alpine.data('passwordToggle', () => ({
    show: false,

    toggle() {
        this.show = !this.show;
    },
}));
