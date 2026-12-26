import Alpine from 'alpinejs';

const ALPHABET_LIST = [
    {
        letter: 'A',
        hands: 2,
        system: 'bisindo',
        desc: 'Tangan dominan mengepal dengan jempol menghadap atas, tangan non-dominan telapak terbuka mendatar menopang di bawah.',
        sibiDiff: 'Pada SIBI hanya 1 tangan mengepal dengan ibu jari menempel tegak di samping telunjuk.',
    },
    {
        letter: 'B',
        hands: 2,
        system: 'bisindo',
        desc: 'Kedua tangan membuka empat jari rapat tegak lurus, ibu jari ditekuk ke dalam telapak, saling berdampingan di depan dada.',
        sibiDiff: 'Pada SIBI hanya 1 tangan tegak dengan empat jari rapat dan ibu jari menekuk di telapak.',
    },
    {
        letter: 'C',
        hands: 1,
        system: 'bisindo',
        desc: 'Satu tangan membentuk huruf C melengkung dengan ibu jari dan keempat jari saling berhadapan.',
        sibiDiff: 'Bentuk serupa pada SIBI menggunakan satu tangan.',
    },
    {
        letter: 'D',
        hands: 2,
        system: 'bisindo',
        desc: 'Tangan dominan mengacungkan jari telunjuk tegak ke atas, tangan lain membentuk lingkaran menempel pada pangkal telunjuk.',
        sibiDiff: 'Pada SIBI 1 tangan: telunjuk tegak, jari lainnya bersama ibu jari membentuk lingkaran.',
    },
    {
        letter: 'E',
        hands: 1,
        system: 'bisindo',
        desc: 'Satu tangan dengan seluruh ujung jari menekuk ke bawah menyentuh ujung ibu jari membentuk lengkungan.',
        sibiDiff: 'Pada SIBI ujung keempat jari ditekuk bertumpu di atas ibu jari.',
    },
    {
        letter: 'F',
        hands: 2,
        system: 'bisindo',
        desc: 'Kedua jari telunjuk dan ibu jari membentuk lingkaran yang saling mengait atau bersentuhan.',
        sibiDiff: 'Pada SIBI 1 tangan: ibu jari dan telunjuk bersentuhan membentuk lingkaran, 3 jari lain tegak.',
    },
    {
        letter: 'G',
        hands: 2,
        system: 'bisindo',
        desc: 'Kedua tangan membentuk kepalan dengan telunjuk saling menunjuk horizontal sejajar.',
        sibiDiff: 'Pada SIBI 1 tangan: telunjuk dan ibu jari mengarah horizontal ke samping.',
    },
    {
        letter: 'H',
        hands: 2,
        system: 'bisindo',
        desc: 'Kedua telapak tangan mendatar, telunjuk dan jari tengah saling menyilang tegak lurus.',
        sibiDiff: 'Pada SIBI 1 tangan: telunjuk dan jari tengah lurus ke samping horizontal.',
    },
    {
        letter: 'I',
        hands: 1,
        system: 'bisindo',
        desc: 'Satu tangan mengepal dengan jari kelingking tegak lurus ke atas.',
        sibiDiff: 'Bentuk identik pada SIBI (hanya kelingking tegak).',
    },
    {
        letter: 'J',
        hands: 1,
        system: 'bisindo',
        desc: 'Kelingking tegak (seperti huruf I) digerakkan meliuk membentuk kurva huruf J di udara.',
        sibiDiff: 'Bentuk serupa dengan gerakan memutar melengkung ke dalam.',
    },
    {
        letter: 'K',
        hands: 2,
        system: 'bisindo',
        desc: 'Tangan kiri tegak sebagai tiang, tangan kanan membentuk huruf V menyentuh tengah tiang.',
        sibiDiff: 'Pada SIBI 1 tangan: telunjuk dan jari tengah tegak terbuka dengan ibu jari di antaranya.',
    },
    {
        letter: 'L',
        hands: 1,
        system: 'bisindo',
        desc: 'Satu tangan membentuk sudut siku-siku 90 derajat dengan ibu jari dan jari telunjuk.',
        sibiDiff: 'Bentuk serupa pada SIBI.',
    },
    {
        letter: 'M',
        hands: 2,
        system: 'bisindo',
        desc: 'Tiga jari (telunjuk, tengah, manis) tangan kanan diletakkan di atas telapak tangan kiri.',
        sibiDiff: 'Pada SIBI 1 tangan: tiga jari ditekuk ke bawah menutupi ibu jari.',
    },
    {
        letter: 'N',
        hands: 2,
        system: 'bisindo',
        desc: 'Dua jari (telunjuk dan tengah) tangan kanan diletakkan di atas telapak tangan kiri.',
        sibiDiff: 'Pada SIBI 1 tangan: dua jari ditekuk ke bawah menutupi ibu jari.',
    },
    {
        letter: 'O',
        hands: 1,
        system: 'bisindo',
        desc: 'Seluruh ujung jari melengkung bertemu dengan ujung ibu jari membentuk lingkaran bulat O.',
        sibiDiff: 'Bentuk serupa pada SIBI.',
    },
    {
        letter: 'P',
        hands: 2,
        system: 'bisindo',
        desc: 'Tangan kiri telunjuk tegak ke atas, tangan kanan membentuk lingkaran di bagian atas tiang telunjuk.',
        sibiDiff: 'Pada SIBI 1 tangan: bentuk K yang diarahkan mengarah ke bawah.',
    },
    {
        letter: 'Q',
        hands: 2,
        system: 'bisindo',
        desc: 'Tangan kiri membentuk lingkaran O, jari telunjuk kanan menempel di sudut bawah sebagai ekor huruf Q.',
        sibiDiff: 'Pada SIBI 1 tangan: bentuk G yang diarahkan menghadap ke bawah.',
    },
    {
        letter: 'R',
        hands: 1,
        system: 'bisindo',
        desc: 'Jari telunjuk dan jari tengah saling menyilang rapat (jari tengah di atas telunjuk).',
        sibiDiff: 'Bentuk serupa pada SIBI.',
    },
    {
        letter: 'S',
        hands: 2,
        system: 'bisindo',
        desc: 'Kedua tangan mengepal kelingking saling mengait di depan dada.',
        sibiDiff: 'Pada SIBI 1 tangan: tangan mengepal dengan ibu jari menyilang di depan empat jari.',
    },
    {
        letter: 'T',
        hands: 2,
        system: 'bisindo',
        desc: 'Telunjuk kiri mendatar horizontal di atas, telunjuk kanan tegak vertikal menopang di tengah (membentuk huruf T).',
        sibiDiff: 'Pada SIBI 1 tangan: ibu jari diselipkan di antara telunjuk dan jari tengah yang mengepal.',
    },
    {
        letter: 'U',
        hands: 1,
        system: 'bisindo',
        desc: 'Jari telunjuk dan jari tengah tegak lurus rapat ke atas, jari lainnya ditekuk bersama ibu jari.',
        sibiDiff: 'Bentuk serupa pada SIBI.',
    },
    {
        letter: 'V',
        hands: 1,
        system: 'bisindo',
        desc: 'Jari telunjuk dan jari tengah terbuka membentuk huruf V (tanda perdamaian).',
        sibiDiff: 'Bentuk serupa pada SIBI.',
    },
    {
        letter: 'W',
        hands: 2,
        system: 'bisindo',
        desc: 'Kedua telapak tangan saling silang membentuk tiga puncak huruf W, atau 1 tangan dengan 3 jari tegak terbuka.',
        sibiDiff: 'Pada SIBI 1 tangan: telunjuk, tengah, manis tegak terbuka membentuk huruf W.',
    },
    {
        letter: 'X',
        hands: 2,
        system: 'bisindo',
        desc: 'Kedua jari telunjuk saling menyilang membentuk tanda silang X di depan dada.',
        sibiDiff: 'Pada SIBI 1 tangan: telunjuk ditekuk melengkung seperti kait pancing.',
    },
    {
        letter: 'Y',
        hands: 2,
        system: 'bisindo',
        desc: 'Ibu jari dan kelingking terbuka melebar (posisi telepon), tangan lain menunjuk atau menopang.',
        sibiDiff: 'Pada SIBI 1 tangan: ibu jari dan kelingking terbuka melebar ke samping.',
    },
    {
        letter: 'Z',
        hands: 1,
        system: 'bisindo',
        desc: 'Jari telunjuk digerakkan menggores lintasan huruf Z zig-zag di udara.',
        sibiDiff: 'Bentuk serupa pada SIBI dengan goresan telunjuk di udara.',
    },
];

const NUMBERS_LIST = [
    { num: '1', desc: 'Jari telunjuk tegak ke atas, jari lain mengepal tertutup.' },
    { num: '2', desc: 'Jari telunjuk dan jari tengah tegak terbuka ke atas.' },
    { num: '3', desc: 'Jari telunjuk, tengah, dan manis tegak terbuka ke atas.' },
    { num: '4', desc: 'Empat jari tegak rapat/terbuka ke atas, ibu jari menekuk di telapak.' },
    { num: '5', desc: 'Kelima jari terbuka lebar menghadap lawan bicara.' },
    { num: '6', desc: 'Ibu jari menyentuh kelingking, tiga jari lainnya tegak.' },
    { num: '7', desc: 'Ibu jari menyentuh jari manis, tiga jari lainnya tegak.' },
    { num: '8', desc: 'Ibu jari menyentuh jari tengah, tiga jari lainnya tegak.' },
    { num: '9', desc: 'Ibu jari menyentuh jari telunjuk membentuk lingkaran, tiga jari tegak.' },
    {
        num: '10',
        desc: 'Ibu jari diacungkan tegak (jempol) lalu digoyangkan ke kanan-kiri atau membentuk angka 1 lalu 0.',
    },
];

const PHRASES_LIST = [
    {
        title: 'Halo / Hai',
        category: 'greetings',
        expression: 'Senyum ramah, kontak mata langsung',
        desc: 'Telapak tangan terbuka di samping pelipis/dahi lalu diayunkan lembut ke arah depan lawan bicara seperti memberi hormat hangat.',
    },
    {
        title: 'Selamat Pagi',
        category: 'greetings',
        expression: 'Wajah cerah, alis sedikit terangkat',
        desc: 'Isyarat "Selamat" (telapak tangan menyapu dada ke atas dengan lembut) diikuti isyarat "Pagi" (tangan kiri horizontal, tangan kanan muncul dari bawah ke atas melambangkan matahari terbit).',
    },
    {
        title: 'Selamat Siang / Sore',
        category: 'greetings',
        expression: 'Senyum bersahabat, tatap mata',
        desc: 'Isyarat "Selamat" lalu tangan kanan tegak lurus ke atas kepala (matahari tepat di atas untuk siang), atau miring serong 45 derajat (untuk sore).',
    },
    {
        title: 'Selamat Malam',
        category: 'greetings',
        expression: 'Tenang, ramah',
        desc: 'Isyarat "Selamat" lalu kedua tangan melengkung turun ke bawah saling silang melambangkan suasana malam yang tenang.',
    },
    {
        title: 'Apa Kabar?',
        category: 'common',
        expression: 'Alis terangkat sedikit, kepala sedikit condong ke depan (menandakan pertanyaan)',
        desc: 'Kedua telapak tangan menghadap atas di depan dada diayunkan sedikit ke samping atau memutar kecil, mengundang jawaban dari lawan bicara.',
    },
    {
        title: 'Terima Kasih',
        category: 'polite',
        expression: 'Senyum tulus, kepala mengangguk kecil',
        desc: 'Ujung jari tangan terbuka menyentuh dagu atau bibir bawah, kemudian digerakkan maju mengarah ke lawan bicara.',
    },
    {
        title: 'Sama-sama / Kembali',
        category: 'polite',
        expression: 'Senyum ramah terbuka',
        desc: 'Kedua telapak tangan terbuka di depan dada digerakkan memutar kecil atau ditangkupkan ramah menunjukkan keterbukaan hati.',
    },
    {
        title: 'Tolong / Mohon Bantuan',
        category: 'polite',
        expression: 'Alis terangkat memohon sopan',
        desc: 'Kedua telapak tangan dirapatkan menangkup di depan dada (seperti gestur memohon) lalu diayunkan maju pelan ke arah lawan bicara.',
    },
    {
        title: 'Maaf',
        category: 'polite',
        expression: 'Wajah menyesal, alis sedikit turun',
        desc: 'Tangan mengepal diletakkan di tengah dada lalu digosokkan memutar searah jarum jam dengan ekspresi tulus.',
    },
    {
        title: 'Nama Saya...',
        category: 'common',
        expression: 'Kontak mata jelas, senyum percaya diri',
        desc: 'Tangan menepuk ringan dada sendiri ("Saya"), lalu telunjuk dan jari tengah menyilang di pelipis atau mengeja nama dengan abjad jari.',
    },
    {
        title: 'Senang Berkenalan',
        category: 'common',
        expression: 'Senyum gembira dan bersahabat',
        desc: 'Isyarat "Senang" (telapak tangan mengusap dada melingkar) dilanjutkan kedua jari telunjuk digerakkan saling mendekat hingga bertemu (melambangkan dua orang bertemu).',
    },
    {
        title: 'Sampai Jumpa',
        category: 'greetings',
        expression: 'Senyum hangat melambai',
        desc: 'Lambaian tangan terbuka perlahan ke arah lawan bicara dengan tatapan hangat.',
    },
    {
        title: 'Rapat / Diskusi Kerja',
        category: 'workplace',
        expression: 'Fokus dan profesional',
        desc: 'Kedua tangan terbuka saling berhadapan digerakkan melingkar mendekat satu sama lain melambangkan sekelompok orang berkumpul dalam satu meja.',
    },
    {
        title: 'Bekerja / Tugas',
        category: 'workplace',
        expression: 'Fokus dan mantap',
        desc: 'Kedua tangan mengepal di depan dada, pergelangan tangan kanan mengetuk ringan di atas pergelangan tangan kiri dua kali.',
    },
    {
        title: 'Selesai / Tuntas',
        category: 'workplace',
        expression: 'Tegas dan puas',
        desc: 'Kedua telapak tangan terbuka di depan dada dibalikkan bersamaan dari posisi menghadap atas menjadi menghadap ke bawah.',
    },
];

const PHRASE_CATEGORY_LABELS = {
    greetings: 'Salam',
    polite: 'Ungkapan sopan',
    common: 'Perkenalan',
    workplace: 'Dunia kerja',
};

function phraseCategoryLabel(category) {
    return PHRASE_CATEGORY_LABELS[category] ?? category;
}

function findLetter(alphabetList, letter) {
    return alphabetList.find((item) => item.letter === letter) ?? alphabetList[0];
}

function filterPhrases(phrasesList, category) {
    if (category === 'all') return phrasesList;

    return phrasesList.filter((phrase) => phrase.category === category);
}

function expandPracticeWord(word, alphabetList) {
    const clean = (word || '').toUpperCase().replace(/[^A-Z]/g, '');

    return clean.split('').map((char) => {
        const found = alphabetList.find((item) => item.letter === char);

        return found ?? { letter: char, hands: 1, desc: `Eja huruf ${char}` };
    });
}

Alpine.data('signLessons', () => ({
    activeTab: 'lessons',
    filterLevel: 'all',
    selectedLetter: 'A',
    practiceWord: 'KITARA',
    phraseCategory: 'all',
    alphabetList: ALPHABET_LIST,
    numbersList: NUMBERS_LIST,
    phrasesList: PHRASES_LIST,

    getSelectedLetter() {
        return findLetter(this.alphabetList, this.selectedLetter);
    },

    getFilteredPhrases() {
        return filterPhrases(this.phrasesList, this.phraseCategory);
    },

    categoryLabel(category) {
        return phraseCategoryLabel(category);
    },

    getPracticeLetters() {
        return expandPracticeWord(this.practiceWord, this.alphabetList);
    },
}));
