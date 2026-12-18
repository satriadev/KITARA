import Alpine from 'alpinejs';

const speech = {
    supported: false,
    speaking: false,

    init() {
        this.supported = 'speechSynthesis' in window;
    },

    resolveText(text, targetId) {
        if (text) {
            return text;
        }

        const target = document.getElementById(targetId);

        return target?.value ?? target?.textContent?.trim() ?? '';
    },

    toggle(text, targetId) {
        if (this.speaking) {
            this.stop();
            return;
        }

        this.speak(text, targetId);
    },

    speak(text, targetId) {
        const content = this.resolveText(text, targetId);

        if (!this.supported || !content) {
            return;
        }

        window.speechSynthesis.cancel();

        const utterance = new SpeechSynthesisUtterance(content);
        utterance.lang = 'id-ID';
        utterance.rate = 1;
        utterance.onend = () => {
            this.speaking = false;
        };
        utterance.onerror = () => {
            this.speaking = false;
        };

        window.speechSynthesis.speak(utterance);
        this.speaking = true;
    },

    stop() {
        if (this.supported) {
            window.speechSynthesis.cancel();
        }

        this.speaking = false;
    },
};

Alpine.data('speech', () => ({ ...speech }));
