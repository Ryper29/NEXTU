<?php
declare(strict_types=1);

/**
 * Daftar Topik Konsultasi Guru BK yang Spesifik dan Kontekstual SMP/SMA
 * (Memenuhi Revisi 2 Dosen: topik sebelumnya dinilai belum cukup spesifik).
 */

function data_topik_konsultasi(): array
{
    return [
        [
            'kategori' => 'Pemilihan Peminatan dan Sekolah Lanjutan',
            'topik' => [
                'Bingung memilih sekolah lanjutan setelah SMP (SMA, SMK, atau MA)',
                'Bingung memilih mata pelajaran pilihan (Kurikulum Merdeka) yang sesuai target kuliah',
                'Bingung membandingkan beberapa pilihan jurusan perguruan tinggi atau jalur vokasi',
            ],
        ],
        [
            'kategori' => 'Kesesuaian Diri, Minat, dan Kemampuan',
            'topik' => [
                'Hasil Tes Holland RIASEC berbeda dengan cita-cita saya saat ini',
                'Memiliki banyak minat sekaligus sehingga sulit menentukan fokus utama',
                'Ragu dengan kemampuan atau nilai akademik saya terhadap syarat jurusan impian',
            ],
        ],
        [
            'kategori' => 'Keluarga dan Pengaruh Lingkungan',
            'topik' => [
                'Perbedaan pilihan jurusan atau karier antara saya dan orang tua atau keluarga',
                'Merasa pilihan saya selama ini hanya ikut teman atau mengikuti tren',
                'Kesulitan menyampaikan rencana masa depan saya kepada orang tua',
            ],
        ],
        [
            'kategori' => 'Rencana Pasca-Lulus dan Kendala Nyata',
            'topik' => [
                'Bingung memilih antara kuliah, langsung bekerja, atau mengikuti kursus keterampilan',
                'Kendala biaya pendidikan dan kebutuhan informasi beasiswa (seperti KIP Kuliah)',
                'Kecemasan menghadapi seleksi masuk PTN, sekolah kedinasan, atau ujian akhir (SNBP/SNBT)',
            ],
        ],
    ];
}

function daftar_semua_topik_konsultasi(): array
{
    $all = [];
    foreach (data_topik_konsultasi() as $grup) {
        foreach ($grup['topik'] as $t) {
            $all[] = $t;
        }
    }
    return $all;
}
