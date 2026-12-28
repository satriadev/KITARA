import Alpine from 'alpinejs';

const DISMISS_DELAY_MS = 5000;

Alpine.data('flashMessage', () => ({
    show: true,
    timer: null,

    init() {
        this.timer = window.setTimeout(() => {
            this.show = false;
        }, DISMISS_DELAY_MS);
    },

    destroy() {
        window.clearTimeout(this.timer);
    },
}));
