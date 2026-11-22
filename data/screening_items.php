<?php
declare(strict_types=1);

/**
 * Instrumen Kuesioner Skrining Awal Kebutuhan Karier Siswa (Modular).
 * Catatan Dosen No. 2, No. 7, dan No. 9:
 * - Memetakan masalah karier siswa agar tepat sasaran dengan fitur NEXTU.
 * - Mencantumkan referensi ilmiah secara eksplisit.
 * - DILARANG menampilkan angka bobot skor (4/3/2/1) di petunjuk maupun tombol pilihan siswa.
 */

function data_skrining(): array
{
    return [
        'versi' => 'skrining-v1-meitasari2021',
        'judul' => 'Kuesioner Skrining Kebutuhan Karier',
        'pengantar' => 'Kuesioner singkat ini membantu memetakan kebutuhan bimbingan kariermu saat ini agar NEXTU dapat menyarankan fitur yang paling tepat untuk kamu mulai lebih dahulu. Tidak ada jawaban benar atau salah, jawablah jujur sesuai kondisimu sekarang.',
        'referensi' => [
            'Meitasari, A., Mulia, E. C. A., Chasanah, L. I., & Kholili, M. I. (2021). Problematika Bimbingan dan Konseling Bidang Karier Peserta Didik SMA: A Systematic Literature Review (SLR). TERAPUTIK, 5(1).',
            'Permendikbud RI Nomor 111 Tahun 2014 tentang Bimbingan dan Konseling pada Pendidikan Dasar dan Pendidikan Menengah.',
            'Hidayah, F., Ramadhana, M. R., Mutiara, T., & Purnamasari, N. (2022). Panduan Implementasi Bimbingan dan Konseling untuk Jenjang Pendidikan Dasar dan Menengah. BSKAP Kemendikbudristek.',
        ],
        'skor_maks_per_butir' => 4,
        // Label untuk siswa TANPA angka bobot (nilai hanya dipakai di belakang layar)
        'skala' => [
            ['kode' => 'SS', 'label' => 'Sangat Sesuai',  'nilai' => 4],
            ['kode' => 'S',  'label' => 'Sesuai',         'nilai' => 3],
            ['kode' => 'KS', 'label' => 'Kurang Sesuai',  'nilai' => 2],
            ['kode' => 'TS', 'label' => 'Tidak Sesuai',   'nilai' => 1],
        ],
        'area' => [
            'kenali_diri' => [
                'judul'     => 'Pengenalan Minat dan Kemampuan Diri',
                'fitur'     => 'Materi Pengantar & Tes Minat Holland',
                'url'       => 'pages/holland_intro.php',
                'deskripsi' => 'Kamu perlu memetakan kecenderungan minat, aktivitas yang disukai, serta kekuatan pribadimu lebih dulu.',
            ],
            'eksplorasi_info' => [
                'judul'     => 'Informasi Profesi dan Pilihan Jurusan',
                'fitur'     => 'Eksplorasi Karier & Rekomendasi Jurusan',
                'url'       => 'pages/explore.php',
                'deskripsi' => 'Kamu membutuhkan gambaran lebih luas tentang ragam profesi, prospek kerja, dan jalur pendidikan lanjutan.',
            ],
            'perencanaan' => [
                'judul'     => 'Penyusunan Rencana dan Langkah Karier',
                'fitur'     => 'Perencanaan Karier',
                'url'       => 'pages/plan.php',
                'deskripsi' => 'Kamu perlu mengubah gambaran cita-cita menjadi target belajar dan langkah konkret yang bertahap.',
            ],
            'dukungan_bk' => [
                'judul'     => 'Diskusi dan Pendampingan Guru BK',
                'fitur'     => 'Konsultasi dengan Guru BK',
                'url'       => 'pages/consultation.php',
                'deskripsi' => 'Kamu sedang membutuhkan ruang aman untuk berdiskusi mengenai keraguan, tekanan, atau perbedaan pilihan dengan orang sekitar.',
            ],
        ],
        'butir' => [
            [
                'area'       => 'kenali_diri',
                'pernyataan' => 'Saya masih bingung mengenali minat, bakat, atau bidang kegiatan yang paling sesuai dengan diri saya.',
            ],
            [
                'area'       => 'kenali_diri',
                'pernyataan' => 'Saya belum yakin apakah kemampuan dan pelajaran yang saya kuasai sekarang cocok dengan cita-cita saya.',
            ],
            [
                'area'       => 'eksplorasi_info',
                'pernyataan' => 'Saya merasa informasi yang saya ketahui tentang ragam profesi, tugas kerja, dan prospeknya masih terbatas.',
            ],
            [
                'area'       => 'eksplorasi_info',
                'pernyataan' => 'Saya masih kesulitan membandingkan pilihan jurusan atau sekolah lanjutan (SMA/SMK/MA atau perguruan tinggi) yang tepat.',
            ],
            [
                'area'       => 'perencanaan',
                'pernyataan' => 'Saya belum memiliki rencana langkah konkret mengenai hal yang perlu dipersiapkan mulai sekarang hingga lulus sekolah.',
            ],
            [
                'area'       => 'perencanaan',
                'pernyataan' => 'Saya sering bingung bagaimana mengatasi hambatan dalam meraih tujuan pendidikan atau karier saya.',
            ],
            [
                'area'       => 'dukungan_bk',
                'pernyataan' => 'Saya merasa bimbang karena pilihan jurusan atau karier saya berbeda dengan keinginan orang tua atau terpengaruh teman.',
            ],
            [
                'area'       => 'dukungan_bk',
                'pernyataan' => 'Saya membutuhkan pendampingan atau diskusi pribadi dengan Guru BK mengenai arah pendidikan dan karier saya.',
            ],
        ],
    ];
}
