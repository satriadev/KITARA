import Alpine from 'alpinejs';

const QUESTIONS = [
    {
        label: 'Ceritakan tentang diri Anda',
        prompt: 'Nama saya ... . Saya berpengalaman ... . Keahlian utama saya adalah ... .',
    },
    {
        label: 'Apa kelebihan dan kekurangan Anda?',
        prompt: 'Kelebihan saya adalah ... . Kekurangan saya adalah ... . Untuk mengatasinya, saya ... .',
    },
    {
        label: 'Ceritakan pengalaman sulit dan cara Anda mengatasinya',
        prompt: 'Saat itu situasinya ... . Tugas saya adalah ... . Saya melakukannya dengan cara ... . Hasilnya ... .',
    },
    {
        label: 'Mengapa Anda melamar posisi ini?',
        prompt: 'Saya melamar posisi ini karena ... . Pengalaman saya yang relevan adalah ... .',
    },
    {
        label: 'Mengapa Anda cocok untuk posisi ini?',
        prompt: 'Saya cocok untuk posisi ini karena ... . Contohnya, saya pernah ... .',
    },
    {
        label: 'Adakah pertanyaan untuk kami?',
        prompt: 'Terima kasih atas penjelasannya. Saya ingin bertanya tentang ... .',
    },
];

Alpine.data('interviewPractice', () => ({
    questions: QUESTIONS,
    selectedIndex: 0,
    answer: '',

    applyQuestion() {
        const question = this.questions[this.selectedIndex];

        if (question) {
            this.answer = question.prompt;
        }
    },
}));
