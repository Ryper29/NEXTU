<?php
declare(strict_types=1);

/**
 * Konten Materi Pembelajaran, Landasan Teori, Nilai Keislaman BKPI,
 * dan Daftar Referensi Ilmiah Resmi (Proposal & Modul NEXTU).
 */

function data_riasec(): array
{
    return [
        'R' => [
            'kode'      => 'R',
            'nama'      => 'Realistic',
            'indonesia' => 'Praktis',
            'ringkas'   => 'Menyukai aktivitas praktik langsung, bekerja dengan alat, mesin, alam, atau menghasilkan karya fisik yang nyata.',
            'ciri'      => [
                'Senang merakit, memperbaiki, atau mengoperasikan alat dan perangkat',
                'Nyaman belajar sambil praktik langsung di lapangan atau laboratorium',
                'Cenderung menyukai hasil kerja yang konkret dan dapat dilihat langsung',
            ],
            'bidang'    => 'Teknik sipil, teknik mesin, elektro, otomotif, pertanian, kehutanan, kuliner, dan konstruksi.',
            'warna'     => '#B45309',
        ],
        'I' => [
            'kode'      => 'I',
            'nama'      => 'Investigative',
            'indonesia' => 'Penyelidik',
            'ringkas'   => 'Menyukai kegiatan meneliti, mengamati, menganalisis data, memecahkan persoalan logis, dan memahami cara kerja sesuatu.',
            'ciri'      => [
                'Rasa ingin tahu tinggi terhadap sebab akibat suatu fenomena',
                'Menikmati eksperimen sains, pemecahan soal logika, atau pemrograman',
                'Teliti saat mencari bukti dan membandingkan informasi',
            ],
            'bidang'    => 'Kedokteran, sains, penelitian, teknologi informasi, sains data, farmasi, dan aktuaria.',
            'warna'     => '#1D4ED8',
        ],
        'A' => [
            'kode'      => 'A',
            'nama'      => 'Artistic',
            'indonesia' => 'Kreatif',
            'ringkas'   => 'Menyukai kegiatan berekspresi, mencipta ide orisinal, seni visual, tulisan, musik, desain, atau media kreatif.',
            'ciri'      => [
                'Senang menghasilkan karya visual, audio, tulisan, atau pertunjukan',
                'Menghargai keindahan, imajinasi, dan kebebasan berekspresi',
                'Mampu melihat sudut pandang baru yang unik dalam memecahkan masalah',
            ],
            'bidang'    => 'Desain komunikasi visual, arsitektur, fotografi, film, musik, kepenulisan, dan produksi konten.',
            'warna'     => '#BE185D',
        ],
        'S' => [
            'kode'      => 'S',
            'nama'      => 'Social',
            'indonesia' => 'Penolong',
            'ringkas'   => 'Menyukai aktivitas membantu, mengajar, mendengarkan, mendampingi, dan melayani perkembangan orang lain.',
            'ciri'      => [
                'Mudah berempati dan nyaman mendengarkan cerita atau kesulitan orang lain',
                'Senang bekerja sama dalam tim, mengajar teman, atau berkegiatan sosial',
                'Peduli terhadap kesejahteraan dan pertumbuhan sesama',
            ],
            'bidang'    => 'Bimbingan dan konseling, pendidikan, psikologi, keperawatan, pekerjaan sosial, dan pelayanan publik.',
            'warna'     => '#047857',
        ],
        'E' => [
            'kode'      => 'E',
            'nama'      => 'Enterprising',
            'indonesia' => 'Penggerak',
            'ringkas'   => 'Menyukai aktivitas memimpin, meyakinkan orang lain, bernegosiasi, mengelola kegiatan, dan membangun usaha.',
            'ciri'      => [
                'Percaya diri berbicara di depan umum atau memimpin diskusi kelompok',
                'Tertarik pada peluang bisnis, pemasaran, organisasi, dan pengambilan keputusan',
                'Bersemangat menggerakkan tim untuk mencapai target bersama',
            ],
            'bidang'    => 'Manajemen bisnis, kewirausahaan, pemasaran digital, ilmu hukum, hubungan masyarakat, dan kepemimpinan.',
            'warna'     => '#6D28D9',
        ],
        'C' => [
            'kode'      => 'C',
            'nama'      => 'Conventional',
            'indonesia' => 'Pengatur',
            'ringkas'   => 'Menyukai keteraturan, pengelolaan data, pencatatan sistematis, ketelitian angka, dan prosedur kerja yang jelas.',
            'ciri'      => [
                'Rapi dalam mengatur jadwal, dokumen, arsip, atau catatan keuangan',
                'Teliti memeriksa detail, angka, dan kesesuaian terhadap aturan',
                'Nyaman bekerja dengan sistem terstruktur dan target yang terukur',
            ],
            'bidang'    => 'Akuntansi, perpajakan, perbankan, administrasi perkantoran, kearsipan, dan manajemen basis data.',
            'warna'     => '#0F766E',
        ],
    ];
}

function data_teori(): array
{
    return [
        [
            'id'        => 'bk_karier',
            'judul'     => 'Konsep Bimbingan dan Konseling Karier',
            'ringkas'   => 'Layanan BK karier membantu peserta didik memahami minat, kemampuan, nilai pribadi, serta peluang pendidikan dan pekerjaan agar mampu mengambil keputusan secara mandiri dan bertanggung jawab.',
            'poin'      => [
                'BK merupakan upaya sistematis, objektif, logis, dan berkelanjutan untuk memfasilitasi kemandirian peserta didik.',
                'NEXTU berfungsi sebagai media pendukung layanan BK karier di sekolah, bukan alat diagnosis psikologis dan bukan pengganti Guru BK.',
                'Penafsiran hasil tes dan pengambilan keputusan karier tetap dianjurkan untuk didiskusikan bersama Guru BK dan orang tua atau wali.',
            ],
            'referensi' => [
                'Permendikbud RI Nomor 111 Tahun 2014 tentang Bimbingan dan Konseling pada Pendidikan Dasar dan Pendidikan Menengah.',
                'Hidayah, F., Ramadhana, M. R., Mutiara, T., & Purnamasari, N. (2022). Panduan Implementasi Bimbingan dan Konseling untuk Jenjang Pendidikan Dasar dan Menengah. BSKAP Kemendikbudristek.',
                'Meitasari, A., Mulia, E. C. A., Chasanah, L. I., & Kholili, M. I. (2021). Problematika Bimbingan dan Konseling Bidang Karier Peserta Didik SMA: A Systematic Literature Review (SLR). TERAPUTIK, 5(1).',
            ],
        ],
        [
            'id'        => 'super',
            'judul'     => 'Teori Perkembangan Karier (Donald E. Super)',
            'ringkas'   => 'Perkembangan karier berlangsung sepanjang rentang kehidupan (life-span, life-space) dan sangat dipengaruhi oleh konsep diri (self-concept).',
            'poin'      => [
                'Usia SMP dan SMA berada pada masa pertumbuhan dan eksplorasi: tahap penting untuk mengenal potensi diri dan menjajaki berbagai peran.',
                'Konsep diri terus berkembang seiring pengalaman belajar, sehingga minat hari ini tidak harus menjadi pilihan yang kaku selamanya.',
                'Di NEXTU, teori ini mendasari kegiatan refleksi kemampuan diri dan peninjauan ulang rencana karier secara berkala.',
            ],
            'referensi' => [
                'Super, D. E. (1980). A life-span, life-space approach to career development. Journal of Vocational Behavior, 16(3), 282-298.',
                'Super, D. E. (1990). A life-span, life-space approach to career development. Dalam D. Brown & L. Brooks (Eds.), Career Choice and Development (2nd ed.). Jossey-Bass.',
            ],
        ],
        [
            'id'        => 'holland',
            'judul'     => 'Teori Tipologi Karier RIASEC (John L. Holland)',
            'ringkas'   => 'Pilihan karier berkaitan dengan kesesuaian antara tipe minat atau kepribadian individu dengan lingkungan kerja yang digolongkan menjadi enam tipe: Realistic, Investigative, Artistic, Social, Enterprising, dan Conventional (RIASEC).',
            'poin'      => [
                'Setiap orang umumnya memiliki kombinasi beberapa tipe minat, dengan tiga tipe terkuat membentuk kode 3 huruf (misalnya SIA atau IRC).',
                'Enam tipe RIASEC dipakai di NEXTU untuk membuka wawasan eksplorasi profesi dan jurusan, bukan untuk mengunci siswa pada satu pekerjaan tertentu.',
                'Kesesuaian minat perlu selalu dipadukan dengan kemampuan akademik, kesiapan belajar, dan informasi nyata dunia kerja.',
            ],
            'referensi' => [
                'Holland, J. L. (1997). Making Vocational Choices: A Theory of Vocational Personalities and Work Environments (3rd ed.). Psychological Assessment Resources.',
                'Nulhusni, N., Afdal, A., & Yusuf, A. M. (2021). Analisis Teori Holland dalam Bimbingan dan Konseling Karier. Schoulid: Indonesian Journal of School Counseling.',
            ],
        ],
        [
            'id'        => 'scct',
            'judul'     => 'Social Cognitive Career Theory / SCCT (Lent, Brown, & Hackett)',
            'ringkas'   => 'Pilihan dan perkembangan karier dipengaruhi oleh keyakinan terhadap kemampuan diri (self-efficacy), harapan terhadap hasil (outcome expectations), tujuan pribadi (goals), serta dukungan dan hambatan lingkungan.',
            'poin'      => [
                'Keyakinan diri dapat tumbuh melalui latihan bertahap, pengalaman berhasil, dan pendampingan dari lingkungan sekitar.',
                'Rencana karier yang baik perlu realistis: mengenali sumber bantuan (Guru BK, orang tua, mentor) sekaligus menyiapkan strategi menghadapi hambatan (misalnya biaya atau nilai pelajaran).',
                'Di NEXTU, teori ini diterapkan dalam penyusunan langkah konkret, identifikasi hambatan dan solusi, serta fitur konsultasi Guru BK.',
            ],
            'referensi' => [
                'Lent, R. W., Brown, S. D., & Hackett, G. (1994). Toward a unifying social cognitive theory of career and academic interest, choice, and performance. Journal of Vocational Behavior, 45(1), 79-122.',
            ],
        ],
    ];
}

function data_materi(): array
{
    return [
        [
            'id'        => 'kenali_dirimu',
            'urutan'    => 1,
            'judul'     => 'Kenali Dirimu dan Landasan Minat Karier',
            'subjudul'  => 'Materi pengantar wajib sebelum Tes Minat & Bakat',
            'durasi'    => '5 menit baca',
            'fitur_url' => 'pages/holland_intro.php',
            'fitur_lbl' => 'Lanjut ke Tes Minat & Bakat',
            'isi'       => [
                'Pengenalan diri adalah langkah paling awal dalam merencanakan pendidikan dan karier. Kamu dapat mulai memperhatikan kegiatan apa yang membuatmu betah mengerjakannya, mata pelajaran yang menarik rasa ingin tahumu, keterampilan yang sering kamu pakai, pengalaman yang membuatmu bangga, serta nilai pribadi yang kamu anggap penting.',
                'Ingat bahwa minat dan kemampuan bukanlah sesuatu yang kaku. Menurut Donald E. Super (1980, 1990), perkembangan karier berlangsung sepanjang hayat dan mengikuti perkembangan konsep diri. Artinya, jawabanmu hari ini adalah potret awal untuk mulai menjelajah, bukan vonis mutlak seumur hidup.',
                'Untuk memudahkan pemetaan minat, John L. Holland (1997) mengelompokkan kecenderungan minat dan lingkungan kerja ke dalam enam tipe RIASEC: Realistic (Praktis), Investigative (Penyelidik), Artistic (Kreatif), Social (Penolong), Enterprising (Penggerak), dan Conventional (Pengatur).',
                'Sementara itu, Social Cognitive Career Theory (Lent, Brown, & Hackett, 1994) mengingatkan bahwa selain minat, keberhasilan karier juga dipengaruhi oleh keyakinan terhadap kemampuan diri (self-efficacy), harapan hasil, tujuan pribadi, serta dukungan dan hambatan di sekitarmu.',
            ],
            'contoh'    => 'Contoh: Siswa yang senang membantu teman memahami pelajaran dan nyaman berbicara di depan kelompok dapat menjadikan hal itu petunjuk awal untuk mengeksplorasi bidang pendidikan, bimbingan dan konseling, komunikasi, atau pelayanan masyarakat, lalu membandingkannya dengan informasi nyata profesi.',
            'referensi' => 'Permendikbud RI No. 111/2014; Super (1980, 1990); Holland (1997); Nulhusni dkk. (2021); Lent, Brown, & Hackett (1994); Modul Bimbingan Karier NEXTU (2026).',
        ],
        [
            'id'        => 'jelajahi_karier',
            'urutan'    => 2,
            'judul'     => 'Jelajahi Dunia Profesi Secara Kritis',
            'subjudul'  => 'Panduan sebelum membuka Katalog Eksplorasi Karier',
            'durasi'    => '4 menit baca',
            'fitur_url' => 'pages/explore.php',
            'fitur_lbl' => 'Buka Eksplorasi Karier',
            'isi'       => [
                'Banyak siswa mengenal sebuah profesi hanya dari namanya atau potongan singkat di media sosial. Padahal, setiap pekerjaan memiliki tugas harian, tuntutan keterampilan, lingkungan kerja, jalur pendidikan, dan tantangan yang berbeda-beda.',
                'Saat mengeksplorasi profesi di NEXTU, biasakan membaca minimal dua profesi yang menarik perhatianmu, lalu bandingkan keduanya secara tenang melalui Lembar Eksplorasi. Perhatikan apakah tugas sehari-harinya cocok dengan kebiasaan belajarmu.',
                'Selalu biasakan memeriksa informasi lanjutan dari sumber resmi yang dapat dipercaya, seperti laman resmi Kementerian Pendidikan, perguruan tinggi tujuan, organisasi profesi, atau wawancara langsung dengan praktisi dan Guru BK.',
            ],
            'contoh'    => 'Contoh: Jika kamu tertarik pada dunia teknologi, bandingkan peran Pengembang Perangkat Lunak dengan Analis Data atau Desainer UI/UX untuk melihat perbedaan tugas harian dan mata pelajaran pendukungnya.',
            'referensi' => 'Hidayah dkk. (2022); Meitasari dkk. (2021); Modul Bimbingan Karier NEXTU Bab II.2 (2026).',
        ],
        [
            'id'        => 'pertimbangkan_jurusan',
            'urutan'    => 3,
            'judul'     => 'Pertimbangkan Jurusan dan Sekolah Lanjutan',
            'subjudul'  => 'Panduan sebelum memilih Rekomendasi Jurusan',
            'durasi'    => '4 menit baca',
            'fitur_url' => 'pages/majors.php',
            'fitur_lbl' => 'Buka Rekomendasi Jurusan',
            'isi'       => [
                'Bagi siswa SMP, keputusan penting yang segera dihadapi adalah memilih jalur SMA, SMK, atau MA sesuai rencana masa depan. Bagi siswa SMA, pilihan mata pelajaran pilihan pada Kurikulum Merdeka serta jurusan perguruan tinggi atau jalur vokasi memerlukan pertimbangan matang.',
                'Pilihan jurusan sebaiknya tidak hanya didasarkan pada tren sesaat atau sekadar ikut teman. Pertimbangkan enam hal penting: kesesuaian minat dan kemampuan, syarat masuk (nilai rapor, seleksi SNBP/SNBT/mandiri, atau portofolio), biaya dan lokasi pendidikan, dukungan keluarga, kesempatan mengembangkan keterampilan, serta pilihan cadangan (alternatif).',
                'Rekomendasi jurusan di NEXTU bersifat sebagai bahan pertimbangan awal dan tidak menjamin keberhasilan otomatis pada satu pekerjaan tertentu.',
            ],
            'contoh'    => 'Contoh: Sebelum menetapkan satu jurusan kuliah utama, simpan 2 sampai 3 jurusan alternatif yang masih serumpun dengan minatmu agar kamu memiliki ruang pertimbangan yang sehat.',
            'referensi' => 'Holland (1997); Hidayah dkk. (2022); Modul Bimbingan Karier NEXTU Bab II.2 (2026).',
        ],
        [
            'id'        => 'rencanakan_langkah',
            'urutan'    => 4,
            'judul'     => 'Rencanakan Langkah Berikutnya',
            'subjudul'  => 'Mengubah cita-cita menjadi tindakan nyata bertahap',
            'durasi'    => '4 menit baca',
            'fitur_url' => 'pages/plan.php',
            'fitur_lbl' => 'Susun Rencana Karier',
            'isi'       => [
                'Keinginan atau cita-cita baru akan berdampak ketika diterjemahkan menjadi langkah kecil yang spesifik, masuk akal, dan bisa segera dilakukan. Berdasarkan pendekatan SCCT (Lent dkk., 1994), menuliskan tujuan, waktu pelaksanaan, sumber bantuan, serta antisipasi hambatan membantu meningkatkan keyakinan diri.',
                'Mulailah dari langkah sederhana yang dapat dikerjakan dalam 7 hari ke depan, kemudian lanjutkan dengan target bulanan atau per semester, seperti memperbaiki nilai mata pelajaran kunci, mengikuti ekstrakurikuler yang relevan, atau mencari informasi beasiswa sejak dini.',
                'Sertakan pula nilai keislaman dalam proses perencanaanmu: ikhtiar yang sungguh-sungguh, tanggung jawab, kejujuran pada kemampuan diri, musyawarah dengan orang tua dan Guru BK, serta tawakal setelah berusaha optimal.',
            ],
            'contoh'    => 'Contoh: Jika kamu berminat di bidang desain, langkah awalmu bisa berupa mencari informasi jurusan DKV, berlatih membuat 1 poster sederhana tiap minggu, menyusun folder portofolio, dan berdiskusi dengan Guru BK mengenai syarat masuknya.',
            'referensi' => 'Lent, Brown, & Hackett (1994); Super (1990); Modul Bimbingan Karier NEXTU Bab II.2 & II.B (2026).',
        ],
        [
            'id'        => 'refleksi_konsultasi',
            'urutan'    => 5,
            'judul'     => 'Refleksi Berkala dan Konsultasi Guru BK',
            'subjudul'  => 'Kapan dan bagaimana berdiskusi dengan Guru BK',
            'durasi'    => '3 menit baca',
            'fitur_url' => 'pages/consultation.php',
            'fitur_lbl' => 'Buka Konsultasi Guru BK',
            'isi'       => [
                'Rencana karier bersifat dinamis. Kamu sangat dianjurkan meninjau ulang rencanamu secara berkala (tiap bulan atau tiap semester) ketika mendapatkan pengalaman belajar atau informasi baru.',
                'Jangan ragu menemui Guru BK apabila kamu merasa masih bingung memilih di antara banyak minat, hasil tes terasa berbeda dengan cita-citamu, mengalami tekanan akademik, memiliki keterbatasan biaya, atau menghadapi perbedaan pilihan jurusan dengan orang tua.',
                'Guru BK hadir untuk mendengarkan secara rahasia sesuai kode etik profesi, membantu memeriksa keakuratan informasi karier, dan mendampingimu menimbang keputusan terbaik secara objektif.',
            ],
            'contoh'    => 'Contoh: Sebelum masuk ruang BK, siapkan Rapor Karier Terpadu dari NEXTU agar diskusi dengan Guru BK langsung fokus pada pertanyaan dan kebutuhan utamamu.',
            'referensi' => 'Permendikbud RI No. 111/2014; UU RI No. 27/2022 tentang Pelindungan Data Pribadi; Modul Bimbingan Karier NEXTU Bab II.2 (2026).',
        ],
    ];
}

function data_nilai_keislaman(): array
{
    return [
        [
            'nilai'     => 'Ikhtiar',
            'penjelasan' => 'Berusaha sungguh-sungguh mengenali potensi diri, belajar tekun, dan mencari informasi pendidikan maupun karier dari sumber yang benar.',
        ],
        [
            'nilai'     => 'Tanggung Jawab dan Amanah',
            'penjelasan' => 'Menyadari bahwa potensi diri adalah amanah sehingga pilihan pendidikan dan karier dipertimbangkan manfaatnya bagi diri sendiri dan masyarakat.',
        ],
        [
            'nilai'     => 'Kejujuran',
            'penjelasan' => 'Jujur terhadap diri sendiri saat mengisi tes minat, mengenali kekuatan dan hal yang masih perlu dilatih, tanpa memaksakan diri demi pujian orang lain.',
        ],
        [
            'nilai'     => 'Musyawarah',
            'penjelasan' => 'Terbuka meminta nasihat dan berdiskusi secara santun bersama Guru BK, orang tua atau wali, dan pihak yang berpengalaman.',
        ],
        [
            'nilai'     => 'Tawakal',
            'penjelasan' => 'Menyerahkan hasil akhir kepada ketetapan Allah SWT dengan hati lapang setelah melakukan usaha terbaik secara terarah.',
        ],
    ];
}

function data_referensi_lengkap(): array
{
    return [
        'Hidayah, F., Ramadhana, M. R., Mutiara, T., & Purnamasari, N. (2022). Panduan implementasi bimbingan dan konseling untuk jenjang pendidikan dasar dan menengah. Badan Standar, Kurikulum, dan Asesmen Pendidikan, Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi.',
        'Holland, J. L. (1997). Making vocational choices: A theory of vocational personalities and work environments (3rd ed.). Psychological Assessment Resources.',
        'Indonesia. (2014). Peraturan Menteri Pendidikan dan Kebudayaan Republik Indonesia Nomor 111 Tahun 2014 tentang Bimbingan dan Konseling pada Pendidikan Dasar dan Pendidikan Menengah.',
        'Indonesia. (2022). Undang-Undang Republik Indonesia Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi.',
        'Lent, R. W., Brown, S. D., & Hackett, G. (1994). Toward a unifying social cognitive theory of career and academic interest, choice, and performance. Journal of Vocational Behavior, 45(1), 79-122.',
        'Meitasari, A., Mulia, E. C. A., Chasanah, L. I., & Kholili, M. I. (2021). Problematika bimbingan dan konseling bidang karier peserta didik SMA: A systematic literature review (SLR). TERAPUTIK: Jurnal Bimbingan dan Konseling, 5(1). https://doi.org/10.26539/teraputik.51648',
        'Nulhusni, N., Afdal, A., & Yusuf, A. M. (2021). Analisis teori Holland dalam bimbingan dan konseling karier. Schoulid: Indonesian Journal of School Counseling. https://doi.org/10.23916/08930011',
        'Rounds, J., Su, R., Lewis, P., & Rivkin, D. (2010). O*NET Interest Profiler Short Form psychometric characteristics: Summary. National Center for O*NET Development.',
        'Super, D. E. (1980). A life-span, life-space approach to career development. Journal of Vocational Behavior, 16(3), 282-298. https://doi.org/10.1016/0001-8791(80)90056-1',
        'Super, D. E. (1990). A life-span, life-space approach to career development. Dalam D. Brown & L. Brooks (Eds.), Career choice and development: Applying contemporary theories to practice (2nd ed.). Jossey-Bass.',
        'UNICEF Office of Research - Innocenti. (2025). Guidance on AI and children: Version 3.0. UNICEF.',
    ];
}
