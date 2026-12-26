<?php

declare(strict_types=1);

/*
 * Data materi bahasa isyarat (C-02) untuk SignLessonSeeder.
 * Kolom mengikuti tabel sign_lessons dan quiz_questions (docs/ARCHITECTURE.md bagian 5).
 * video_url sengaja null: pilih video yang boleh disematkan (lihat docs/content/README.md), lalu isi di sini.
 * Tampilan harus tetap berfungsi tanpa video (tampilkan transkrip).
 */
return [
    [
        'title' => 'Mengenal Bahasa Isyarat: SIBI dan BISINDO',
        'level' => 1,
        'description' => 'Kenali dua sistem isyarat di Indonesia, siapa penggunanya, dan mengapa bahasa isyarat adalah bahasa yang utuh.',
        'video_url' => 'https://www.youtube.com/watch?v=bEwC4D18vdA',
        'image_path' => 'images/sign-lessons/visual-1a-sibi-bisindo.svg',
        'image_alt' => 'Dua kolom perbandingan. SIBI adalah sistem isyarat yang dipakai resmi di SLB, sedangkan BISINDO adalah bahasa isyarat yang tumbuh alami di komunitas Tuli.',
        'transcript' => <<<'TXT'
            Bahasa isyarat bukan sekadar gerakan tangan pengganti kata. Ia adalah bahasa visual yang utuh dengan tata bahasanya sendiri, dan setiap negara memiliki bahasa isyaratnya sendiri.

            Di Indonesia dikenal dua sistem. BISINDO (Bahasa Isyarat Indonesia) tumbuh secara alami di antara komunitas Tuli dan dipakai dalam percakapan sehari-hari. BISINDO berpola visual dan mengikuti makna serta konteks, bukan urutan kata bahasa Indonesia lisan. Di beberapa daerah terdapat variasi isyarat, mirip dialek pada bahasa lisan.

            SIBI (Sistem Isyarat Bahasa Indonesia) disusun oleh pemerintah untuk menerjemahkan tata bahasa Indonesia ke dalam isyarat, termasuk awalan dan akhiran, dan dipakai dalam pengajaran di Sekolah Luar Biasa (SLB). Abjad SIBI umumnya diisyaratkan dengan satu tangan. Abjad BISINDO banyak memakai dua tangan, meskipun tidak semua hurufnya dua tangan, dan bentuknya dapat bervariasi antardaerah.

            Selain gerakan tangan, ekspresi wajah dan bahasa tubuh adalah bagian dari pesan. Materi di KITARA berfokus pada BISINDO karena itulah bahasa sehari-hari komunitas Tuli. Untuk belajar langsung, ikuti kelas yang dikelola komunitas Tuli, misalnya Pusbisindo (Pusat Bahasa Isyarat Indonesia) yang berada di bawah naungan Gerkatin (Gerakan untuk Kesejahteraan Tunarungu Indonesia).

            Transkrip Video Pengenalan:
            Video memperagakan perbandingan visual antara sistem SIBI dan BISINDO. Instruktur Tuli memperlihatkan bahwa SIBI menggunakan gerakan satu tangan yang terstruktur kaku mengikuti imbuhan kata bahasa Indonesia formal, sedangkan BISINDO memanfaatkan gerakan tangan visual yang luwes dan ekspresi wajah yang tegas untuk menyampaikan makna secara langsung dan efisien.
            Sumber video: [Tutorial] Abjad dalam Bisindo dan SIBI (STT Abdiel).
            TXT,
        'questions' => [
            [
                'question' => 'Bahasa isyarat mana yang tumbuh alami di komunitas Tuli Indonesia dan dipakai sehari-hari?',
                'options' => [
                    'SIBI, sistem yang disusun pemerintah untuk pengajaran',
                    'BISINDO, bahasa isyarat alami komunitas Tuli',
                    'ASL, bahasa isyarat yang berkembang di Amerika Serikat',
                    'BSL, bahasa isyarat yang berkembang di Inggris Raya',
                ],
                'correct_index' => 1,
                'explanation' => 'BISINDO berkembang alami dalam komunitas Tuli. SIBI disusun pemerintah untuk keperluan pengajaran.',
            ],
            [
                'question' => 'Pernyataan yang benar tentang SIBI adalah...',
                'options' => [
                    'Tumbuh alami dari percakapan sehari-hari komunitas Tuli di berbagai daerah',
                    'Disusun mengikuti tata bahasa Indonesia dan dipakai di SLB',
                    'Mengisyaratkan abjad memakai dua tangan secara bergantian',
                    'Tidak pernah dipakai di lingkungan pendidikan formal mana pun',
                ],
                'correct_index' => 1,
                'explanation' => 'SIBI dibuat untuk menerjemahkan tata bahasa Indonesia ke dalam isyarat, termasuk awalan dan akhiran, dan dipakai di SLB.',
            ],
            [
                'question' => 'Apakah semua negara memakai bahasa isyarat yang sama?',
                'options' => [
                    'Ya, ada satu bahasa isyarat universal yang dipahami semua orang Tuli',
                    'Ya, semuanya mengikuti ASL karena berasal dari satu rumpun',
                    'Tidak, hanya Indonesia yang memiliki lebih dari satu sistem isyarat',
                    'Tidak, setiap negara punya bahasa isyaratnya sendiri',
                ],
                'correct_index' => 3,
                'explanation' => 'Tidak ada satu bahasa isyarat universal. Setiap komunitas Tuli mengembangkan bahasa isyaratnya sendiri.',
            ],
            [
                'question' => 'Selain gerakan tangan, apa yang menjadi bagian penting pesan dalam BISINDO?',
                'options' => [
                    'Gerak bibir tanpa suara saja, tanpa gerakan tangan',
                    'Ekspresi wajah dan bahasa tubuh',
                    'Kerasnya suara saat berisyarat dalam ruangan',
                    'Kecepatan mengetik pesan pada ponsel lawan bicara',
                ],
                'correct_index' => 1,
                'explanation' => 'Ekspresi wajah dan bahasa tubuh ikut membawa makna dan menandai jenis kalimat.',
            ],
            [
                'question' => 'Pusbisindo didirikan di bawah naungan organisasi apa?',
                'options' => [
                    'Kementerian Sosial melalui program layanan rehabilitasi',
                    'Komisi Penyiaran Indonesia bersama stasiun televisi nasional',
                    'Persatuan guru Sekolah Luar Biasa di tingkat nasional',
                    'Gerkatin, organisasi komunitas Tuli Indonesia',
                ],
                'correct_index' => 3,
                'explanation' => 'Pusbisindo berdiri pada 2009 di bawah naungan Gerkatin untuk memperkuat dan mengajarkan BISINDO.',
            ],
        ],
    ],
    [
        'title' => 'Etika Berkomunikasi dengan Teman Tuli',
        'level' => 1,
        'description' => 'Cara menarik perhatian, mengatur posisi dan cahaya, memilih istilah yang tepat, dan tetap sabar saat komunikasi tersendat.',
        'video_url' => null,
        'image_path' => null,
        'image_alt' => null,
        'transcript' => <<<'TXT'
            Tuli (dengan huruf T kapital) menunjuk pada identitas budaya komunitas yang berkomunikasi dengan bahasa isyarat. Istilah resmi yang lazim dipakai adalah tunarungu. Hindari istilah "tuli-bisu": banyak orang Tuli bisa bersuara tetapi memilih berisyarat, sehingga istilah itu dianggap tidak tepat dan merendahkan.

            Menarik perhatian. Tepuk bahu dengan ringan atau lambaikan tangan di jangkauan pandangnya. Jangan berteriak, menarik lengan dengan kuat, atau melempar benda.

            Posisi dan cahaya. Menghadaplah langsung, pastikan wajah Anda terkena cahaya (jangan membelakangi jendela), dan jangan menutup mulut atau wajah saat berbicara. Tidak semua ucapan terbaca dari gerak bibir, jadi jangan bergantung pada itu.

            Saat komunikasi tersendat. Gunakan tulisan, ketikan di ponsel, atau gestur sederhana. Bersabarlah, ulangi dengan lebih pelan, dan jangan meminta orang lain menjawab untuknya.

            Beri perhatian penuh. Saat teman Tuli berisyarat, simpan ponsel Anda dan tatap lawan bicara. Menoleh berarti tidak membaca isyaratnya.

            Transkrip Video Etika Komunikasi:
            Video memperagakan etika dasar berkomunikasi: cara berdiri berhadapan menghadap cahaya, sentuhan lembut di bahu untuk memanggil, mempertahankan kontak visual saat lawan bicara berisyarat, serta menggunakan gerakan bibir yang wajar tanpa perlu mengeraskan suara atau berteriak.
            TXT,
        'questions' => [
            [
                'question' => 'Cara yang tepat menarik perhatian teman Tuli adalah...',
                'options' => [
                    'Menepuk bahu dengan ringan atau melambai di depannya',
                    'Berteriak dari kejauhan agar suaranya terdengar jelas',
                    'Menarik lengannya dengan kuat agar langsung menoleh',
                    'Melempar benda kecil ke arahnya dari seberang ruangan',
                ],
                'correct_index' => 0,
                'explanation' => 'Sentuhan ringan di bahu atau lambaian terlihat jelas dan sopan. Berteriak tidak membantu orang Tuli.',
            ],
            [
                'question' => 'Saat berbicara dengan teman Tuli yang membaca gerak bibir, sikap yang tepat adalah...',
                'options' => [
                    'Berdiri membelakangi jendela agar wajah tersorot cahaya matahari',
                    'Menghadap langsung, cahaya cukup, dan mulut tidak tertutup',
                    'Berbicara sangat keras dan dibesar-besarkan agar terbaca bibir',
                    'Berbicara sambil berjalan agar suasana terasa lebih santai',
                ],
                'correct_index' => 1,
                'explanation' => 'Wajah harus terlihat jelas. Membelakangi cahaya membuat wajah gelap, dan tidak semua ucapan terbaca dari bibir.',
            ],
            [
                'question' => 'Mengapa istilah "tuli-bisu" sebaiknya dihindari?',
                'options' => [
                    'Karena banyak orang Tuli bisa bersuara, dan istilah itu dianggap tidak tepat',
                    'Karena terlalu panjang dan sulit diucapkan dalam percakapan sehari-hari di kantor',
                    'Karena istilah itu hanya dipakai di luar negeri dan tidak dikenal di Indonesia',
                    'Karena sudah menjadi istilah hukum resmi di Indonesia',
                ],
                'correct_index' => 0,
                'explanation' => 'Banyak orang Tuli mampu bersuara tetapi memilih berisyarat. Pakai "Tuli" atau "tunarungu".',
            ],
            [
                'question' => 'Komunikasi tersendat karena Anda belum bisa berisyarat. Tindakan yang tepat adalah...',
                'options' => [
                    'Menghindari percakapan agar tidak terasa canggung bagi kedua belah pihak',
                    'Menulis di kertas atau ponsel, memakai gestur sederhana, dan bersabar',
                    'Meminta orang lain menjawab mewakilinya supaya lebih cepat',
                    'Mengulang kalimat yang sama dengan suara yang lebih keras',
                ],
                'correct_index' => 1,
                'explanation' => 'Tulisan dan gestur sederhana menjaga percakapan tetap berjalan tanpa mengabaikan orangnya.',
            ],
        ],
    ],
    [
        'title' => 'Abjad Jari dan Mengeja Nama',
        'level' => 1,
        'description' => 'Pahami fungsi abjad jari, perbedaannya pada SIBI dan BISINDO, serta cara mengeja nama dengan jelas.',
        'video_url' => 'https://www.youtube.com/watch?v=AZ8pT075NFI',
        'image_path' => null,
        'image_alt' => null,
        'transcript' => <<<'TXT'
            Abjad jari dipakai untuk mengeja kata yang belum punya isyarat sendiri, terutama nama orang, nama tempat, dan istilah baru. Ia pelengkap kosakata isyarat, bukan pengganti seluruh bahasa isyarat.

            Abjad SIBI diisyaratkan dengan satu tangan, sedangkan abjad BISINDO melibatkan dua tangan. Karena itu, pastikan Anda belajar dari sumber yang sesuai dengan sistem yang dipakai lawan bicara.

            Tips mengeja nama:
            1. Eja dengan ritme yang stabil, tidak terburu-buru.
            2. Letakkan tangan di depan dada atau bahu sehingga terlihat jelas.
            3. Berhenti sejenak di antara kata, lalu pastikan lawan bicara memahami.
            4. Ulangi dengan senang hati jika diminta.

            Latihan sederhana: eja nama Anda sendiri, lalu nama benda di sekitar Anda, lima menit setiap hari. Banyak orang Tuli memiliki "nama isyarat" yang biasanya diberikan oleh sesama Tuli. Sebelum itu, perkenalkan diri dengan mengeja nama.

            Cara belajar terbaik adalah berlatih langsung dengan penutur Tuli atau mengikuti kelas yang dikelola komunitas Tuli, karena isyarat berkembang di komunitas dan dapat berbeda antardaerah.

            Transkrip Video Abjad Jari:
            Video memperagakan peragaan abjad BISINDO A sampai Z secara teratur dari tampak depan. Instruktur memperlihatkan ritme peragaan yang stabil, orientasi telapak tangan ke arah lawan bicara, serta penempatan kedua tangan yang seimbang di depan dada saat membentuk huruf abjad.
            Sumber video: haiDokter bersama GERKATIN dan PUSBISINDO.
            TXT,
        'questions' => [
            [
                'question' => 'Abjad jari paling sering dipakai untuk apa?',
                'options' => [
                    'Mengeja nama orang, tempat, atau istilah yang belum punya isyarat',
                    'Menggantikan seluruh kosakata isyarat dalam percakapan sehari-hari',
                    'Menulis pesan panjang sebagai pengganti surel dan dokumen resmi',
                    'Hanya untuk menyebutkan angka dan hitungan sederhana',
                ],
                'correct_index' => 0,
                'explanation' => 'Abjad jari melengkapi kosakata isyarat, terutama untuk nama dan istilah baru.',
            ],
            [
                'question' => 'Apa perbedaan mencolok abjad SIBI dan BISINDO?',
                'options' => [
                    'SIBI memakai dua tangan, BISINDO memakai satu tangan',
                    'Keduanya sama persis dan bisa saling menggantikan',
                    'Keduanya hanya mengandalkan gerak bibir tanpa tangan',
                    'SIBI memakai satu tangan, BISINDO memakai dua tangan',
                ],
                'correct_index' => 3,
                'explanation' => 'Abjad SIBI satu tangan, abjad BISINDO melibatkan dua tangan.',
            ],
            [
                'question' => 'Saat mengeja nama dengan abjad jari, sebaiknya...',
                'options' => [
                    'Secepat mungkin supaya percakapan tidak memakan banyak waktu lawan bicara',
                    'Sambil menoleh ke arah lain supaya terlihat santai dan natural',
                    'Dengan ritme stabil dan jelas, lalu pastikan lawan bicara paham',
                    'Tanpa mengulang walaupun lawan bicara meminta diulang',
                ],
                'correct_index' => 2,
                'explanation' => 'Ritme stabil dan konfirmasi pemahaman mencegah salah tangkap, terutama untuk nama.',
            ],
            [
                'question' => 'Cara belajar BISINDO yang paling dianjurkan adalah...',
                'options' => [
                    'Hanya menonton banyak video di rumah tanpa pernah berlatih langsung dengan orang lain',
                    'Menghafal daftar gambar isyarat tanpa praktik',
                    'Berlatih langsung dengan penutur Tuli atau kelas komunitas Tuli seperti Pusbisindo',
                    'Belajar dari orang dengar yang baru menguasai beberapa isyarat',
                ],
                'correct_index' => 2,
                'explanation' => 'BISINDO tumbuh di komunitas Tuli dan bervariasi antardaerah, sehingga berlatih langsung dengan penuturnya paling efektif.',
            ],
        ],
    ],
    [
        'title' => 'Salam dan Ungkapan Sehari-hari',
        'level' => 2,
        'description' => 'Kerangka percakapan perkenalan, peran ekspresi wajah dalam kalimat tanya, dan sikap saat belum paham isyarat lawan bicara.',
        'video_url' => 'https://www.youtube.com/watch?v=NaafQwd0XEY',
        'image_path' => null,
        'image_alt' => null,
        'transcript' => <<<'TXT'
            Ungkapan dasar yang perlu dikuasai lebih dulu: halo, selamat pagi/siang/malam, apa kabar, terima kasih, maaf, tolong, ya, tidak, dan sampai jumpa. Pelajari bentuk isyaratnya dari pengajar atau video yang dibuat penutur Tuli.

            Ekspresi wajah dan gerak kepala adalah bagian dari tata bahasa isyarat. Keduanya membantu menandai apakah sebuah kalimat berupa pernyataan, pertanyaan, atau penolakan. Karena BISINDO berpola visual dan mengikuti makna serta konteks, urutan isyaratnya tidak selalu sama dengan urutan kata bahasa Indonesia lisan.

            Kerangka percakapan perkenalan (urutan makna, bukan terjemahan kata per kata):
            A: Halo. Apa kabar?
            B: Baik. Nama saya (eja nama). Kamu?
            A: Nama saya (eja nama). Senang kenal.

            Sikap yang baik saat belajar:
            - Tatap wajah lawan bicara, bukan ponsel.
            - Minta berisyarat lebih pelan jika terlalu cepat.
            - Jika tidak paham, minta diulang atau tuliskan. Jangan pura-pura paham.
            - Terbiasa adalah kunci: semakin sering berlatih dengan penutur Tuli, semakin cepat lancar.

            Transkrip Video Salam dan Ungkapan Sehari-hari:
            Video memperagakan salam harian: Halo, Selamat Pagi/Siang/Malam, Apa Kabar, Terima Kasih, Maaf, dan Tolong. Instruktur menunjukkan bagaimana ekspresi ramah dan alis sedikit terangkat memperkuat nada sapaan dan pertanyaan dalam percakapan sehari-hari.
            Sumber video: Everyday Phrases in BISINDO Part 1 (Dan Hyuk).
            TXT,
        'questions' => [
            [
                'question' => 'Selain gerakan tangan, apa yang membantu menandai bahwa sebuah kalimat adalah pertanyaan?',
                'options' => [
                    'Panjang jeda saja',
                    'Warna pakaian pembicara',
                    'Ekspresi wajah dan gerak kepala',
                    'Jarak berdiri kedua pembicara yang berbeda',
                ],
                'correct_index' => 2,
                'explanation' => 'Ekspresi wajah dan gerak kepala adalah bagian dari tata bahasa isyarat.',
            ],
            [
                'question' => 'Mengapa urutan isyarat tidak selalu sama dengan urutan kata bahasa Indonesia lisan?',
                'options' => [
                    'Karena isyarat dibuat tanpa aturan sehingga bebas disusun',
                    'Karena orang Tuli tidak memahami bahasa Indonesia',
                    'Karena isyarat harus dilakukan secepat mungkin',
                    'BISINDO berpola visual dan mengikuti makna serta konteks',
                ],
                'correct_index' => 3,
                'explanation' => 'BISINDO punya tata bahasa sendiri yang bersifat visual, berbeda dari SIBI yang mengikuti struktur bahasa Indonesia.',
            ],
            [
                'question' => 'Anda tidak memahami isyarat lawan bicara. Tindakan terbaik adalah...',
                'options' => [
                    'Meminta mengulang lebih pelan atau menuliskannya',
                    'Pura-pura paham dan mengangguk agar percakapan berlanjut',
                    'Mengalihkan topik pembicaraan',
                    'Meminta orang lain menafsirkan tanpa bertanya padanya',
                ],
                'correct_index' => 0,
                'explanation' => 'Meminta pengulangan atau tulisan menunjukkan rasa hormat dan mencegah salah paham.',
            ],
            [
                'question' => 'Mengapa sebaiknya tidak bermain ponsel saat teman Tuli berisyarat?',
                'options' => [
                    'Karena suara notifikasi ponsel mengganggu gerakan tangan pembicara',
                    'Isyarat hanya boleh dilakukan di ruangan tanpa gawai',
                    'Agar baterai ponsel tidak cepat habis',
                    'Perhatian visual penuh dibutuhkan untuk membaca isyarat',
                ],
                'correct_index' => 3,
                'explanation' => 'Isyarat dibaca dengan mata. Menoleh berarti melewatkan pesan.',
            ],
        ],
    ],
    [
        'title' => 'Bahasa Isyarat di Tempat Kerja',
        'level' => 2,
        'description' => 'Kosakata kerja, akomodasi saat wawancara, dan cara menyampaikan instruksi yang inklusif.',
        'video_url' => null,
        'image_path' => null,
        'image_alt' => null,
        'transcript' => <<<'TXT'
            Kosakata kerja yang berguna: lamaran, wawancara, jadwal, tugas, rapat, atasan, rekan kerja, gaji, libur, dan izin. Pelajari isyaratnya dari penutur Tuli, dan eja istilah khusus perusahaan dengan abjad jari.

            UU Nomor 8 Tahun 2016 mengakui hak penyandang disabilitas atas akomodasi yang layak, yaitu penyesuaian yang diperlukan agar mereka dapat bekerja setara. Untuk teman Tuli, akomodasi komunikasi yang wajar diminta antara lain juru bahasa isyarat (JBI), pertanyaan wawancara yang ditulis atau ditampilkan sebagai teks, dan teks langsung pada pertemuan daring.

            Di KITARA, setiap lowongan menampilkan label akomodasi. Gunakan label itu untuk mengetahui dukungan yang disiapkan pemberi kerja sebelum melamar, dan sampaikan kebutuhan Anda pada pesan lamaran.

            Bagi pemberi kerja:
            - Sampaikan instruksi kerja secara tertulis selain penjelasan langsung (pesan, surel, atau daftar tugas).
            - Pada wawancara daring, nyalakan teks langsung atau hadirkan JBI di layar, dan pastikan hanya satu orang berbicara pada satu waktu.
            - Tanyakan cara komunikasi yang paling nyaman, jangan berasumsi.

            Transkrip Video Komunikasi di Tempat Kerja:
            Video memperagakan peragaan kosakata tempat kerja seperti rapat, bekerja, tugas, jadwal, dan selesai. Diberikan contoh alur percakapan singkat saat meminta klarifikasi tugas dengan gestur tangan jelas dan tulisan ringkas sebagai penunjang.
            TXT,
        'questions' => [
            [
                'question' => 'Akomodasi komunikasi yang wajar diminta pelamar Tuli saat wawancara adalah...',
                'options' => [
                    'Pengurangan jumlah pertanyaan wawancara agar lebih singkat',
                    'Penilaian tanpa wawancara sama sekali',
                    'Juru bahasa isyarat atau pertanyaan tertulis',
                    'Wawancara di luar jam kerja saja',
                ],
                'correct_index' => 2,
                'explanation' => 'JBI atau pertanyaan tertulis menghilangkan hambatan komunikasi tanpa mengubah standar penilaian.',
            ],
            [
                'question' => 'Di KITARA, label akomodasi pada lowongan berguna untuk...',
                'options' => [
                    'Mengetahui dukungan yang disiapkan pemberi kerja sejak awal',
                    'Menentukan besaran gaji yang ditawarkan perusahaan',
                    'Mengurutkan lowongan berdasarkan tanggal pemasangan terbaru',
                    'Menggantikan keahlian yang dibutuhkan pada lowongan itu',
                ],
                'correct_index' => 0,
                'explanation' => 'Label akomodasi menunjukkan dukungan seperti akses kursi roda, jam fleksibel, atau komunikasi tertulis.',
            ],
            [
                'question' => 'Cara menyampaikan instruksi kerja yang paling inklusif bagi karyawan Tuli adalah...',
                'options' => [
                    'Hanya lewat penjelasan lisan saat rapat berlangsung',
                    'Secara tertulis, selain penjelasan langsung',
                    'Lewat telepon suara agar lebih cepat',
                    'Melalui rekan kerja yang menyampaikan seperlunya saja',
                ],
                'correct_index' => 1,
                'explanation' => 'Instruksi tertulis dapat dirujuk ulang dan mengurangi salah tafsir bagi semua orang.',
            ],
            [
                'question' => 'Wawancara daring dengan pelamar Tuli sebaiknya...',
                'options' => [
                    'Mematikan kamera agar koneksi lancar dan tidak terganggu',
                    'Berbicara cepat dan bergantian tanpa jeda supaya wawancara selesai tepat waktu tanpa alat bantu',
                    'Menyalakan teks langsung atau JBI di layar, satu pembicara dalam satu waktu',
                    'Mengirim pertanyaan setelah wawancara selesai',
                ],
                'correct_index' => 2,
                'explanation' => 'Kamera menyala, teks atau JBI terlihat, dan giliran bicara yang jelas membuat wawancara adil.',
            ],
        ],
    ],
    [
        'title' => 'Bekerja dengan Juru Bahasa Isyarat (JBI)',
        'level' => 3,
        'description' => 'Peran JBI, cara berbicara saat ada JBI, dan praktik rapat yang membuat penerjemahan berjalan baik.',
        'video_url' => null,
        'image_path' => 'images/sign-lessons/visual-6a-posisi-jbi.svg',
        'image_alt' => 'Denah rapat dilihat dari atas. JBI duduk di samping pembicara dan menghadap karyawan Tuli, sehingga keduanya terlihat sekaligus, dan tidak membelakangi jendela.',
        'transcript' => <<<'TXT'
            Juru bahasa isyarat (JBI) menerjemahkan dua arah antara bahasa isyarat dan bahasa lisan. JBI bersikap netral, tidak memberi pendapat atas nama siapa pun, dan menjaga kerahasiaan isi percakapan.

            Cara berbicara saat ada JBI:
            - Bicaralah langsung kepada orang Tuli dan tatap dia, bukan kepada JBI. Gunakan kalimat orang pertama ("Saya ingin menanyakan...").
            - Berbicara dengan kecepatan wajar dan beri jeda.
            - Jangan meminta JBI menjawab, berpendapat, atau mengerjakan hal di luar perannya.

            Praktik rapat yang membantu:
            1. Bagikan bahan rapat dan daftar istilah sebelumnya agar JBI dapat mempersiapkan diri.
            2. Satu pembicara pada satu waktu, dan sebut nama sebelum berbicara supaya orang Tuli tahu siapa yang bicara.
            3. Atur posisi JBI di dekat pembicara dan terlihat jelas oleh orang Tuli, dengan pencahayaan cukup.
            4. Untuk sesi panjang, lebih dari sekitar satu jam, siapkan dua JBI yang bergantian dan beri jeda berkala.

            Transkrip Video Bekerja Bersama JBI:
            Video memperagakan simulasi rapat bersama juru bahasa isyarat. Pembicara duduk menghadap karyawan Tuli dengan JBI berada tepat di samping pembicara. Pembicara berbicara normal menggunakan kata ganti pertama sambil tetap menjaga kontak mata dengan karyawan Tuli.
            TXT,
        'questions' => [
            [
                'question' => 'Saat ada JBI, kepada siapa Anda berbicara?',
                'options' => [
                    'Kepada JBI karena dialah yang menerjemahkan percakapan',
                    'Kepada atasan orang Tuli',
                    'Kepada siapa saja yang paling dekat',
                    'Langsung kepada orang Tuli, sambil menatapnya',
                ],
                'correct_index' => 3,
                'explanation' => 'Percakapan terjadi antara Anda dan orang Tuli. JBI hanya menjembatani bahasanya.',
            ],
            [
                'question' => 'Peran JBI yang tepat adalah...',
                'options' => [
                    'Memberi saran atau pendapat atas nama orang Tuli yang didampingi',
                    'Menjadi juru bicara yang menentukan isi pesan',
                    'Mencatat rapat sekaligus menjadi notulen',
                    'Menerjemahkan dua arah secara netral dan menjaga kerahasiaan',
                ],
                'correct_index' => 3,
                'explanation' => 'JBI netral dan terikat kerahasiaan. Ia tidak menambah, mengurangi, atau berpendapat.',
            ],
            [
                'question' => 'Mengapa bahan rapat sebaiknya dibagikan sebelum acara?',
                'options' => [
                    'Agar peserta tidak perlu hadir pada rapat itu',
                    'Agar JBI dapat mempelajari istilah dan konteks lebih dulu',
                    'Agar rapat selesai tanpa diskusi atau tanya jawab sama sekali',
                    'Agar JBI bisa mengubah isi bahan sesuai kebutuhan',
                ],
                'correct_index' => 1,
                'explanation' => 'Persiapan istilah dan konteks meningkatkan ketepatan penerjemahan.',
            ],
            [
                'question' => 'Untuk sesi penerjemahan lebih dari sekitar satu jam, sebaiknya...',
                'options' => [
                    'Satu JBI cukup tanpa jeda sampai sesi berakhir',
                    'Mempersingkat penerjemahan dengan hanya merangkum inti pembicaraan',
                    'Menyiapkan dua JBI yang bergantian dan jeda berkala',
                    'Meminta JBI berbicara lebih cepat',
                ],
                'correct_index' => 2,
                'explanation' => 'Menerjemahkan sangat melelahkan. Dua JBI yang bergantian menjaga mutu terjemahan.',
            ],
            [
                'question' => 'Aturan rapat yang membantu JBI dan peserta Tuli adalah...',
                'options' => [
                    'Beberapa orang berbicara bersamaan agar rapat lebih efisien',
                    'Satu pembicara pada satu waktu dan menyebut nama sebelum bicara',
                    'Berbicara sambil membelakangi peserta agar lebih santai dan akrab',
                    'Bergantian bicara tanpa menyebut nama',
                ],
                'correct_index' => 1,
                'explanation' => 'Giliran yang jelas memungkinkan orang Tuli mengikuti siapa yang berbicara.',
            ],
        ],
    ],
    [
        'title' => 'Membangun Tempat Kerja Inklusif untuk Karyawan Tuli',
        'level' => 3,
        'description' => 'Dasar hukum, praktik keselamatan, rapat daring, penilaian kinerja yang adil, dan langkah awal tim yang ramah isyarat.',
        'video_url' => null,
        'image_path' => 'images/sign-lessons/visual-7a-kantor-inklusif.svg',
        'image_alt' => 'Denah kantor dengan meja rapat melingkar, alarm berlampu, papan informasi, teks di layar, dan meja karyawan Tuli yang menghadap pintu.',
        'transcript' => <<<'TXT'
            Dasar hukum. UU Nomor 8 Tahun 2016 tentang Penyandang Disabilitas mewajibkan pemerintah, pemerintah daerah, BUMN, dan BUMD mempekerjakan paling sedikit 2 persen penyandang disabilitas, dan perusahaan swasta paling sedikit 1 persen dari jumlah pegawai.

            Praktik yang membuat tempat kerja benar-benar inklusif:
            - Keselamatan. Lengkapi alarm bunyi dengan alarm visual seperti lampu berkedip, dan pastikan pengumuman darurat juga tersedia secara visual atau tertulis.
            - Rapat daring. Nyalakan teks langsung dan bagikan notulen tertulis setelah rapat. Jangan mengandalkan kemampuan membaca bibir lewat kamera.
            - Komunikasi sehari-hari. Sediakan jalur tertulis (pesan, surel, papan tugas) dan jalur JBI untuk pertemuan penting.
            - Penilaian kinerja. Nilai berdasarkan hasil kerja yang telah disepakati, bukan kemampuan berbicara atau mendengar.
            - Budaya tim. Selenggarakan pengenalan kesadaran Tuli bagi tim dan dorong rekan belajar isyarat dasar.

            Langkah awal: tanyakan kepada karyawan Tuli cara komunikasi yang paling nyaman, sepakati bersama (tertulis atau JBI), lalu mulai belajar isyarat dasar sebagai tim.

            Transkrip Video Kantor Inklusif:
            Video memperlihatkan penerapan fasilitas kerja ramah Tuli: integrasi lampu strobo pada alarm gedung, layar presentasi dengan takarir otomatis (live captions), susunan meja rapat melingkar yang memungkinkan semua peserta saling melihat, serta panduan komunikasi tim tertulis.
            TXT,
        'questions' => [
            [
                'question' => 'Menurut UU Nomor 8 Tahun 2016, perusahaan swasta wajib mempekerjakan penyandang disabilitas paling sedikit berapa persen dari jumlah pegawai?',
                'options' => ['1 persen', '2 persen', '5 persen', '10 persen'],
                'correct_index' => 0,
                'explanation' => 'Swasta paling sedikit 1 persen. Pemerintah, pemda, BUMN, dan BUMD paling sedikit 2 persen.',
            ],
            [
                'question' => 'Perlengkapan keselamatan yang inklusif bagi karyawan Tuli adalah...',
                'options' => [
                    'Alarm visual seperti lampu berkedip selain alarm bunyi',
                    'Alarm bunyi yang lebih keras dan terdengar hingga seluruh gedung',
                    'Pengumuman lisan lewat pengeras suara',
                    'Tidak perlu perubahan apa pun',
                ],
                'correct_index' => 0,
                'explanation' => 'Peringatan visual memastikan karyawan Tuli mengetahui keadaan darurat.',
            ],
            [
                'question' => 'Praktik rapat daring yang inklusif adalah...',
                'options' => [
                    'Menyalakan teks langsung dan membagikan notulen tertulis',
                    'Menonaktifkan teks langsung demi menjaga kualitas suara rapat',
                    'Meminta peserta Tuli membaca bibir lewat kamera',
                    'Menghindari mengundang peserta Tuli',
                ],
                'correct_index' => 0,
                'explanation' => 'Teks langsung dan notulen tertulis membuat isi rapat dapat diakses semua orang.',
            ],
            [
                'question' => 'Penilaian kinerja yang adil bagi karyawan Tuli didasarkan pada...',
                'options' => [
                    'Hasil kerja yang telah disepakati bersama atasan',
                    'Kemampuan berbicara dan mendengar dalam rapat tim',
                    'Seberapa sering ia berbicara di rapat',
                    'Kesan rekan terhadap cara bicaranya',
                ],
                'correct_index' => 0,
                'explanation' => 'Kinerja diukur dari hasil kerja, bukan dari cara berkomunikasi.',
            ],
            [
                'question' => 'Langkah awal tim yang ingin ramah isyarat adalah...',
                'options' => [
                    'Meminta karyawan Tuli membaca bibir dan menyesuaikan diri dengan cara kerja tim yang sudah ada',
                    'Menghindari rapat lintas tim',
                    'Belajar isyarat dasar dan menyepakati cara komunikasi bersama karyawan',
                    'Menyerahkan semua komunikasi ke satu orang',
                ],
                'correct_index' => 2,
                'explanation' => 'Keputusan dibuat bersama karyawan, dan belajar isyarat dasar menunjukkan komitmen tim.',
            ],
        ],
    ],
];
