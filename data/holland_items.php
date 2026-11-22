<?php
declare(strict_types=1);

/**
 * Instrumen Tes Minat Karier Holland (RIASEC) - Modular & Data-Driven.
 *
 * CATATAN PENGEMBANGAN:
 * Seluruh sistem skoring dan tampilan Tes Holland membaca file ini secara dinamis.
 * Apabila klien mengirimkan daftar pernyataan Tes Holland final lain di kemudian hari,
 * cukup perbarui array 'versi', 'referensi', 'skala', dan 'butir' di file ini saja
 * tanpa perlu mengubah kode logika maupun database.
 *
 * KEPATUHAN CATATAN DOSEN:
 * - No. 7: Mencantumkan sumber referensi ilmiah secara eksplisit.
 * - No. 9: Skala jawaban siswa TIDAK menampilkan angka bobot skor (4/3/2/1).
 */

function data_holland(): array
{
    return [
        'versi' => 'holland-riasec-30-onet-adaptasi-v1',
        'judul' => 'Tes Minat Karier Holland (RIASEC)',
        'catatan_instrumen' => 'Terdiri atas 30 pernyataan minat aktivitas (5 pernyataan untuk setiap tipe Realistic, Investigative, Artistic, Social, Enterprising, dan Conventional) yang diadaptasi untuk remaja SMP/SMA.',
        'referensi' => [
            'Holland, J. L. (1997). Making Vocational Choices: A Theory of Vocational Personalities and Work Environments (3rd ed.). Psychological Assessment Resources.',
            'Rounds, J., Su, R., Lewis, P., & Rivkin, D. (2010). O*NET Interest Profiler Short Form Psychometric Characteristics: Summary. National Center for O*NET Development (adaptasi domain aktivitas RIASEC Bahasa Indonesia).',
            'Nulhusni, N., Afdal, A., & Yusuf, A. M. (2021). Analisis Teori Holland dalam Bimbingan dan Konseling Karier. Schoulid: Indonesian Journal of School Counseling.',
        ],
        'skor_min_per_butir'  => 1,
        'skor_maks_per_butir' => 4,
        // DILARANG menampilkan angka bobot skor di label UI siswa!
        'skala' => [
            ['kode' => 'SS', 'label' => 'Sangat Sesuai', 'nilai' => 4],
            ['kode' => 'S',  'label' => 'Sesuai',        'nilai' => 3],
            ['kode' => 'KS', 'label' => 'Kurang Sesuai', 'nilai' => 2],
            ['kode' => 'TS', 'label' => 'Tidak Sesuai',  'nilai' => 1],
        ],
        'butir' => [
            // Putaran 1
            ['tipe' => 'R', 'pernyataan' => 'Merakit, memperbaiki, atau merawat peralatan rumah tangga, sepeda, maupun perangkat elektronik sederhana.'],
            ['tipe' => 'I', 'pernyataan' => 'Melakukan percobaan sains atau mencari tahu alasan ilmiah di balik suatu peristiwa alam.'],
            ['tipe' => 'A', 'pernyataan' => 'Menggambar ilustrasi, membuat sketsa, atau mendesain poster dan tampilan visual.'],
            ['tipe' => 'S', 'pernyataan' => 'Membantu teman yang kesulitan memahami materi pelajaran sekolah.'],
            ['tipe' => 'E', 'pernyataan' => 'Memimpin rapat kelompok, organisasi sekolah, atau kepanitiaan suatu acara.'],
            ['tipe' => 'C', 'pernyataan' => 'Menyusun jadwal kegiatan, daftar tugas, atau arsip dokumen secara rapi dan teratur.'],

            // Putaran 2
            ['tipe' => 'R', 'pernyataan' => 'Bekerja langsung di luar ruangan seperti merawat tanaman, mengukur lahan, atau membuat kerajinan kayu.'],
            ['tipe' => 'I', 'pernyataan' => 'Memecahkan soal logika, teka-teki matematika, atau menelusuri kesalahan pada program komputer.'],
            ['tipe' => 'A', 'pernyataan' => 'Menulis cerita pendek, puisi, naskah video, atau artikel kreatif sesuai gayaku sendiri.'],
            ['tipe' => 'S', 'pernyataan' => 'Mendengarkan keluh kesah teman dengan penuh perhatian dan memberi dukungan moral.'],
            ['tipe' => 'E', 'pernyataan' => 'Merencanakan ide jualan sederhana atau menawarkan produk/jasa kepada orang lain.'],
            ['tipe' => 'C', 'pernyataan' => 'Memeriksa ketelitian catatan angka, daftar hadir, atau laporan keuangan kegiatan kelas.'],

            // Putaran 3
            ['tipe' => 'R', 'pernyataan' => 'Mengoperasikan alat praktik di bengkel, dapur tata boga, atau laboratorium teknis.'],
            ['tipe' => 'I', 'pernyataan' => 'Membaca artikel pengetahuan, teknologi, kesehatan, atau hasil penelitian untuk menambah wawasan.'],
            ['tipe' => 'A', 'pernyataan' => 'Membuat karya foto, menyunting video, atau memainkan alat musik dan bernyanyi.'],
            ['tipe' => 'S', 'pernyataan' => 'Mengikuti kegiatan relawan sosial, bakti masyarakat, atau pengajaran untuk anak-anak.'],
            ['tipe' => 'E', 'pernyataan' => 'Berbicara di depan banyak orang untuk meyakinkan pendengar tentang suatu gagasan.'],
            ['tipe' => 'C', 'pernyataan' => 'Mengolah data dalam tabel spreadsheet agar mudah dibaca dan bebas dari kesalahan.'],

            // Putaran 4
            ['tipe' => 'R', 'pernyataan' => 'Membuat model bangunan, maket, atau benda fungsional yang bisa langsung digunakan.'],
            ['tipe' => 'I', 'pernyataan' => 'Mengumpulkan fakta dan menganalisis data sebelum menarik sebuah kesimpulan.'],
            ['tipe' => 'A', 'pernyataan' => 'Menata dekorasi ruangan, pameran sekolah, atau memilih paduan warna yang serasi.'],
            ['tipe' => 'S', 'pernyataan' => 'Bekerja sama dalam tim untuk mendampingi orang lain mencapai tujuan bersama.'],
            ['tipe' => 'E', 'pernyataan' => 'Mengambil inisiatif mengatur pembagian tugas dan target ketika kelompok sedang kebingungan.'],
            ['tipe' => 'C', 'pernyataan' => 'Mengikuti prosedur dan petunjuk kerja yang jelas langkah demi langkah secara konsisten.'],

            // Putaran 5
            ['tipe' => 'R', 'pernyataan' => 'Mempelajari cara kerja mesin, kelistrikan, jaringan kabel, atau peralatan teknik lainnya.'],
            ['tipe' => 'I', 'pernyataan' => 'Meneliti cara mengatasi masalah kesehatan, lingkungan, atau sistem komputer secara mendalam.'],
            ['tipe' => 'A', 'pernyataan' => 'Menciptakan ide konten, desain kemasan, atau karya seni yang berbeda dari biasanya.'],
            ['tipe' => 'S', 'pernyataan' => 'Menjelaskan informasi bermanfaat agar orang lain merasa terbantu dan lebih tenang.'],
            ['tipe' => 'E', 'pernyataan' => 'Bernegosiasi mencari sponsor, kerja sama, atau kesepakatan yang saling menguntungkan.'],
            ['tipe' => 'C', 'pernyataan' => 'Menjaga kerapian berkas administrasi, kode arsip, dan ketepatan waktu pengumpulan laporan.'],
        ],
    ];
}
