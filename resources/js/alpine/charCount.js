import Alpine from 'alpinejs';

Alpine.data('charCount', (max) => ({
    count: 0,
    max,

    init() {
        const field = this.$root.querySelector('textarea');

        this.count = field ? field.value.length : 0;
    },

    update(value) {
        this.count = value.length;
    },
}));
