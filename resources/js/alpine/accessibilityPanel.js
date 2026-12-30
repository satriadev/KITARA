import Alpine from 'alpinejs';

const TEXT_SIZE_KEY = 'kitara-text-size';
const CONTRAST_KEY = 'kitara-contrast';
const TEXT_SIZES = ['md', 'lg', 'xl'];

function readPreference(key) {
    try {
        return window.localStorage.getItem(key);
    } catch {
        return null;
    }
}

function writePreference(key, value) {
    try {
        window.localStorage.setItem(key, value);
    } catch {
        // Storage may be unavailable; the preference just will not persist.
    }
}

const a11yStore = {
    textSize: 'md',
    contrast: 'normal',
    ready: false,

    bootstrap() {
        if (this.ready) {
            return;
        }

        const savedSize = readPreference(TEXT_SIZE_KEY);
        const savedContrast = readPreference(CONTRAST_KEY);

        if (TEXT_SIZES.includes(savedSize)) {
            this.textSize = savedSize;
        }

        if (savedContrast === 'high') {
            this.contrast = 'high';
        }

        this.ready = true;
        this.apply();
    },

    apply() {
        document.documentElement.dataset.textSize = this.textSize;
        document.documentElement.dataset.contrast = this.contrast;
    },

    setTextSize(size) {
        if (!TEXT_SIZES.includes(size)) {
            return;
        }

        this.textSize = size;
        this.apply();
        writePreference(TEXT_SIZE_KEY, size);
    },

    setContrast(value) {
        this.contrast = value === 'high' ? 'high' : 'normal';
        this.apply();
        writePreference(CONTRAST_KEY, this.contrast);
    },

    toggleContrast() {
        this.setContrast(this.contrast === 'high' ? 'normal' : 'high');
    },
};

function a11yBinding() {
    return {
        textSize: 'md',
        contrast: 'normal',

        init() {
            const store = this.$store.a11y;
            store.bootstrap();

            const sync = () => {
                this.textSize = store.textSize;
                this.contrast = store.contrast;
            };

            sync();
            Alpine.effect(sync);
        },

        setTextSize(size) {
            this.$store.a11y.setTextSize(size);
        },

        setContrast(value) {
            this.$store.a11y.setContrast(value);
        },

        toggleContrast() {
            this.$store.a11y.toggleContrast();
        },
    };
}

Alpine.store('a11y', a11yStore);
Alpine.data('accessibilityPanel', () => ({
    open: false,
    ...a11yBinding(),
}));
Alpine.data('a11yQuick', () => a11yBinding());
