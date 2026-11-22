<?php
declare(strict_types=1);

/**
 * Angket Evaluasi Produk NEXTU (18 Pernyataan + 4 Pertanyaan Terbuka)
 * dan 5 Pertanyaan Refleksi Akhir (Proposal BAB IV & Lampiran Modul).
 *
 * KEPATUHAN CATATAN DOSEN NO. 9 & REVISI 4:
 * - DILARANG menampilkan angka bobot (4), (3), (2), (1) pada petunjuk maupun pilihan siswa.
 * - Skor 4..1 hanya dihitung otomatis di belakang layar sistem & ditampilkan rekapnya di Dashboard Guru BK.
 * - Salah ketik pada dokumen sumber ("memberikan" -> "mengenali", "ekspolrasi" -> "eksplorasi",
 *   "mempersiapkab" -> "mempersiapkan") telah dirapikan.
 */

function data_evaluasi(): array
{
    return [
        'judul' => 'Angket Evaluasi Aplikasi NEXTU',
        'tujuan' => 'Angket ini bertujuan mengetahui penilaianmu terhadap aplikasi NEXTU sebagai media pendukung bimbingan dan konseling karier. Jawablah jujur sesuai pengalamanmu menggunakan aplikasi ini.',
        'referensi' => 'Proposal Pengembangan Produk Aplikasi NEXTU BAB IV & Lampiran Modul Bimbingan Karier NEXTU (2026).',
        // TANPA angka bobot di tampilan siswa
        'skala' => [
            ['kode' => 'SS',  'label' => 'Sangat Setuju',       'nilai' => 4],
            ['kode' => 'S',   'label' => 'Setuju',              'nilai' => 3],
            ['kode' => 'TS',  'label' => 'Tidak Setuju',        'nilai' => 2],
            ['kode' => 'STS', 'label' => 'Sangat Tidak Setuju', 'nilai' => 1],
        ],
        'aspek' => [
            [
                'judul' => 'Tampilan dan kemudahan penggunaan',
                'pernyataan' => [
                    'Tampilan aplikasi NEXTU menarik dan sesuai untuk siswa SMP/SMA.',
                    'Menu dan tombol aplikasi NEXTU mudah dipahami.',
                    'Alur penggunaan aplikasi NEXTU mudah diikuti.',
                ],
            ],
            [
                'judul' => 'Pengenalan minat dan kemampuan diri',
                'pernyataan' => [
                    'Fitur refleksi membantu saya mengenali minat dan bakat yang saya miliki.',
                    'Pertanyaan refleksi membantu saya mengenali kemampuan dan kelebihan diri.',
                    'Hasil refleksi dapat menjadi bahan pertimbangan untuk mengenali potensi diri.',
                ],
            ],
            [
                'judul' => 'Informasi dan eksplorasi karier',
                'pernyataan' => [
                    'Fitur eksplorasi karier memberikan informasi tentang berbagai pilihan profesi.',
                    'Informasi mengenai jurusan dan jalur pendidikan lanjutan mudah dipahami.',
                    'Informasi karier dalam NEXTU membantu saya mengetahui pilihan masa depan yang sebelumnya belum saya ketahui.',
                ],
            ],
            [
                'judul' => 'Rekomendasi jurusan dan karier',
                'pernyataan' => [
                    'Fitur rekomendasi membantu saya mengeksplorasi jurusan yang sesuai dengan minat dan kemampuan saya.',
                    'Rekomendasi karier dapat menjadi bahan pertimbangan dalam menentukan pilihan masa depan.',
                    'Saya memahami bahwa rekomendasi NEXTU bukan satu-satunya penentu pilihan karier saya.',
                ],
            ],
            [
                'judul' => 'Perencanaan karier',
                'pernyataan' => [
                    'Fitur perencanaan karier membantu saya menentukan tujuan masa depan.',
                    'Fitur ini membantu saya memikirkan langkah yang perlu dilakukan untuk mencapai tujuan karier.',
                    'NEXTU mendorong saya untuk lebih mempersiapkan pendidikan atau karier setelah lulus.',
                ],
            ],
            [
                'judul' => 'Konsultasi dengan Guru BK dan manfaat aplikasi',
                'pernyataan' => [
                    'Fitur konsultasi memudahkan saya mengetahui cara mendapatkan bantuan dari Guru BK mengenai karier.',
                    'NEXTU dapat menjadi media pendukung layanan Bimbingan dan Konseling karier di sekolah.',
                    'Secara keseluruhan, NEXTU berpotensi membantu siswa mengenali diri dan merencanakan karier.',
                ],
            ],
        ],
        'pertanyaan_terbuka' => [
            'Fitur NEXTU apa yang paling bermanfaat menurut Anda?',
            'Apakah kesulitan atau kebingungan yang Anda temukan saat mencoba aplikasi NEXTU?',
            'Informasi atau fitur apa yang perlu ditambahkan ke dalam NEXTU?',
            'Apa saran Anda agar NEXTU menjadi media bimbingan karier yang lebih menarik dan mudah digunakan?',
        ],
    ];
}

function data_refleksi_akhir(): array
{
    return [
        'Apa hal baru yang saya ketahui tentang minat atau kemampuan diri saya?',
        'Profesi atau jurusan apa yang ingin saya pelajari lebih lanjut? Mengapa?',
        'Informasi apa yang masih perlu saya cari sebelum menentukan pilihan?',
        'Apa satu langkah kecil yang bisa saya lakukan dalam tujuh hari ke depan?',
        'Siapa yang dapat saya ajak berdiskusi jika membutuhkan bantuan?',
    ];
}
