import Alpine from 'alpinejs';

Alpine.data('modal', () => ({
    open(dialog) {
        if (dialog && typeof dialog.showModal === 'function' && !dialog.open) {
            dialog.showModal();
        }
    },

    close(dialog) {
        if (dialog && typeof dialog.close === 'function' && dialog.open) {
            dialog.close();
        }
    },
}));
