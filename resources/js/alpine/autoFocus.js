import Alpine from 'alpinejs';

Alpine.data('autoFocus', () => ({
    init() {
        this.$el.focus();
    },
}));
