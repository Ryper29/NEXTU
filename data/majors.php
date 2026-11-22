<?php
declare(strict_types=1);

/**
 * Katalog 16 Rekomendasi Jurusan / Bidang Studi (termasuk BKPI).
 * Dilengkapi jalur persiapan SMP (SMA/SMK/MA), mata pelajaran pendukung Kurikulum Merdeka,
 * ruang lingkup, dan prospek studi.
 */

function data_jurusan(): array
{
    return [
        [
            'id' => 'bkpi',
            'nama' => 'Bimbingan dan Konseling Pendidikan Islam (BKPI)',
            'rumpun' => 'Pendidikan & Konseling',
            'tipe' => ['S', 'I'],
            'ruang_lingkup' => 'Mempelajari teori konseling, perkembangan peserta didik, asesmen minat-bakat, serta layanan bimbingan pendidikan dan karier berlandaskan nilai keislaman.',
            'mapel_pendukung' => 'Pendidikan Agama Islam, Bahasa Indonesia, Sosiologi, dan Psikologi/Pancasila.',
            'jalur_persiapan' => 'SMA atau MA semua peminatan; aktif di kegiatan sosial, OSIS, atau konselor sebaya (PIK-R) menjadi nilai tambah.',
            'prospek_studi' => 'Guru BK di SMP/SMA/MTs/MA, konselor pendidikan, pendamping remaja di lembaga sosial, dan pengembang media layanan BK.',
        ],
        [
            'id' => 'psikologi',
            'nama' => 'Psikologi',
            'rumpun' => 'Ilmu Sosial & Kesehatan Mental',
            'tipe' => ['S', 'I'],
            'ruang_lingkup' => 'Mempelajari perilaku dan proses mental manusia, perkembangan anak dan remaja, psikologi pendidikan, klinis, hingga industri dan organisasi.',
            'mapel_pendukung' => 'Sosiologi, Biologi, Matematika (statistika), dan Bahasa Indonesia.',
            'jalur_persiapan' => 'SMA/MA dengan minat pada ilmu sosial maupun sains; biasakan membaca riset dan melatih keterampilan mendengar aktif.',
            'prospek_studi' => 'Psikolog (setelah pendidikan profesi), konselor, praktisi pengembangan SDM (HRD), dan peneliti perilaku.',
        ],
        [
            'id' => 'pendidikan-guru',
            'nama' => 'Pendidikan Guru (PGSD / Pendidikan Mapel)',
            'rumpun' => 'Pendidikan',
            'tipe' => ['S', 'C', 'A'],
            'ruang_lingkup' => 'Mempelajari ilmu pedagogik, psikologi belajar, pengembangan media pembelajaran, dan penguasaan bidang studi sesuai jenjang sekolah.',
            'mapel_pendukung' => 'Mata pelajaran sesuai bidang ajar yang dipilih, Bahasa Indonesia, dan Pendidikan Pancasila.',
            'jalur_persiapan' => 'SMA/MA/SMK sesuai bidang yang diminati; melatih kemampuan menjelaskan materi dan mengelola kelas.',
            'prospek_studi' => 'Guru SD/SMP/SMA/SMK (setelah PPG), pengembang kurikulum, tutor lembaga pendidikan, dan edutech specialist.',
        ],
        [
            'id' => 'informatika',
            'nama' => 'Teknik Informatika / Ilmu Komputer',
            'rumpun' => 'Teknologi & Komputer',
            'tipe' => ['I', 'C', 'R'],
            'ruang_lingkup' => 'Mempelajari algoritma, pemrograman perangkat lunak, basis data, jaringan komputer, keamanan siber, dan kecerdasan buatan.',
            'mapel_pendukung' => 'Matematika tingkat lanjut, Informatika, Fisika, dan Bahasa Inggris.',
            'jalur_persiapan' => 'SMK RPL/TKJ atau SMA dengan mapel pilihan Matematika/Informatika; mulai buat proyek coding kecil sejak sekolah.',
            'prospek_studi' => 'Pengembang aplikasi web/mobile, perekayasa perangkat lunak, ahli keamanan siber, dan pengelola sistem.',
        ],
        [
            'id' => 'sains-data',
            'nama' => 'Statistika & Sains Data',
            'rumpun' => 'Matematika & Data',
            'tipe' => ['I', 'C'],
            'ruang_lingkup' => 'Mempelajari teori probabilitas, pengolahan data skala besar, pemodelan statistik, serta visualisasi temuan untuk pengambilan keputusan.',
            'mapel_pendukung' => 'Matematika, Informatika, dan Ekonomi.',
            'jalur_persiapan' => 'SMA/MA dengan penguatan Matematika dan logika; berlatih mengolah tabel data dan grafik.',
            'prospek_studi' => 'Analis data, ilmuwan data, aktuaris, peneliti survei (BPS/lembaga riset), dan analis risiko keuangan.',
        ],
        [
            'id' => 'kedokteran',
            'nama' => 'Kedokteran',
            'rumpun' => 'Kesehatan',
            'tipe' => ['I', 'S'],
            'ruang_lingkup' => 'Mempelajari anatomi tubuh manusia, penyakit, farmakologi, pemeriksaan klinis, serta etika pelayanan kesehatan masyarakat.',
            'mapel_pendukung' => 'Biologi, Kimia, Fisika, dan Matematika.',
            'jalur_persiapan' => 'SMA/MA dengan mapel pilihan Biologi dan Kimia; memerlukan ketekunan belajar jangka panjang hingga pendidikan profesi.',
            'prospek_studi' => 'Dokter umum, dokter spesialis (setelah pendidikan lanjutan), peneliti medis, dan pengelola layanan kesehatan.',
        ],
        [
            'id' => 'farmasi',
            'nama' => 'Farmasi',
            'rumpun' => 'Kesehatan & Sains',
            'tipe' => ['I', 'C', 'S'],
            'ruang_lingkup' => 'Mempelajari formulasi obat, kimia farmasi, bahan alam obat, keamanan penggunaan obat, serta manajemen kefarmasian.',
            'mapel_pendukung' => 'Kimia, Biologi, dan Matematika.',
            'jalur_persiapan' => 'SMK Farmasi atau SMA/MA dengan mapel pilihan Kimia dan Biologi.',
            'prospek_studi' => 'Apoteker (setelah profesi), analis kontrol mutu industri farmasi/kosmetik, peneliti obat herbal, dan pengawas BPOM.',
        ],
        [
            'id' => 'keperawatan',
            'nama' => 'Keperawatan & Kesehatan Masyarakat',
            'rumpun' => 'Kesehatan',
            'tipe' => ['S', 'R', 'I'],
            'ruang_lingkup' => 'Mempelajari praktik asuhan keperawatan klinis, pertolongan pertama, gizi, promosi kesehatan, dan pencegahan penyakit masyarakat.',
            'mapel_pendukung' => 'Biologi, Sosiologi, dan Bahasa Indonesia.',
            'jalur_persiapan' => 'SMK Keperawatan atau SMA/MA; aktif di Palang Merah Remaja (PMR) memberi pengalaman dasar yang sangat baik.',
            'prospek_studi' => 'Perawat profesional (Ners), penyuluh kesehatan masyarakat, pengelola K3, dan tenaga kesehatan di dalam maupun luar negeri.',
        ],
        [
            'id' => 'teknik-sipil',
            'nama' => 'Teknik Sipil',
            'rumpun' => 'Teknik & Rekayasa',
            'tipe' => ['R', 'I'],
            'ruang_lingkup' => 'Mempelajari mekanika teknik, struktur bangunan, jalan raya, jembatan, sumber daya air, serta manajemen proyek konstruksi.',
            'mapel_pendukung' => 'Matematika tingkat lanjut, Fisika, dan Informatika.',
            'jalur_persiapan' => 'SMK Teknik Bangunan (DPIB) atau SMA dengan fokus Matematika dan Fisika.',
            'prospek_studi' => 'Insinyur sipil, perencana struktur, manajer proyek konstruksi, dan pengawas infrastruktur pemerintah.',
        ],
        [
            'id' => 'teknik-elektro',
            'nama' => 'Teknik Elektro & Mekatronika',
            'rumpun' => 'Teknik & Rekayasa',
            'tipe' => ['R', 'I', 'C'],
            'ruang_lingkup' => 'Mempelajari sistem tenaga listrik, elektronika, kendali otomatis, robotika, telekomunikasi, dan energi terbarukan.',
            'mapel_pendukung' => 'Fisika, Matematika, dan Informatika.',
            'jalur_persiapan' => 'SMK Teknik Listrik/Elektronika/Mekatronika atau SMA; ikut ekskul robotik atau kelistrikan sangat mendukung.',
            'prospek_studi' => 'Insinyur kelistrikan, spesialis otomasi pabrik, teknisi energi surya, dan pengembang perangkat pintar (IoT).',
        ],
        [
            'id' => 'agroteknologi',
            'nama' => 'Agroteknologi / Pertanian',
            'rumpun' => 'Pertanian & Lingkungan',
            'tipe' => ['R', 'I'],
            'ruang_lingkup' => 'Mempelajari ilmu tanah, pemuliaan tanaman, perlindungan tanaman, hidroponik, dan teknologi budidaya pertanian berkelanjutan.',
            'mapel_pendukung' => 'Biologi, Kimia, dan Geografi.',
            'jalur_persiapan' => 'SMK Pertanian atau SMA/MA dengan ketertarikan pada alam dan sains terapan.',
            'prospek_studi' => 'Agronomis, peneliti pangan, manajer perkebunan, penyuluh pertanian, dan wirausaha agribisnis modern.',
        ],
        [
            'id' => 'dkv',
            'nama' => 'Desain Komunikasi Visual (DKV)',
            'rumpun' => 'Seni & Desain',
            'tipe' => ['A', 'E'],
            'ruang_lingkup' => 'Mempelajari prinsip desain grafis, ilustrasi, fotografi, tipografi, branding, animasi, hingga perancangan antarmuka digital.',
            'mapel_pendukung' => 'Seni Budaya, Informatika, dan Bahasa Indonesia.',
            'jalur_persiapan' => 'SMK DKV/Multimedia atau SMA; siapkan portofolio karya gambar/desain sejak kelas X atau XI.',
            'prospek_studi' => 'Desainer grafis, desainer UI/UX, ilustrator, art director, dan pengarah kreatif media digital.',
        ],
        [
            'id' => 'arsitektur',
            'nama' => 'Arsitektur',
            'rumpun' => 'Desain & Teknik',
            'tipe' => ['A', 'R', 'I'],
            'ruang_lingkup' => 'Mempelajari perancangan ruang dan bangunan, estetika lingkungan binaan, struktur dasar, tata kota, serta arsitektur hijau.',
            'mapel_pendukung' => 'Matematika, Seni Budaya, dan Fisika.',
            'jalur_persiapan' => 'SMA atau SMK Teknik Bangunan; latih keterampilan sketsa ruang dan pengamatan tata bangunan.',
            'prospek_studi' => 'Arsitek profesional, desainer interior, perencana kawasan, dan konsultan bangunan ramah lingkungan.',
        ],
        [
            'id' => 'ilmu-komunikasi',
            'nama' => 'Ilmu Komunikasi',
            'rumpun' => 'Komunikasi & Media',
            'tipe' => ['A', 'S', 'E'],
            'ruang_lingkup' => 'Mempelajari komunikasi massa, jurnalistik, hubungan masyarakat (PR), periklanan, penyiaran, dan strategi media digital.',
            'mapel_pendukung' => 'Bahasa Indonesia, Bahasa Inggris, dan Sosiologi.',
            'jalur_persiapan' => 'SMA/MA/SMK; aktif di majalah dinding, jurnalistik sekolah, debat, atau tim publikasi acara.',
            'prospek_studi' => 'Jurnalis, praktisi humas, penyiar, manajer media sosial, dan produser konten.',
        ],
        [
            'id' => 'manajemen',
            'nama' => 'Manajemen & Bisnis Digital',
            'rumpun' => 'Ekonomi & Bisnis',
            'tipe' => ['E', 'C'],
            'ruang_lingkup' => 'Mempelajari pengelolaan organisasi, pemasaran, operasional, keuangan perusahaan, sumber daya manusia, dan kewirausahaan.',
            'mapel_pendukung' => 'Ekonomi, Matematika, dan Bahasa Inggris.',
            'jalur_persiapan' => 'SMK Bisnis/Pemasaran atau SMA/MA; aktif memimpin organisasi atau proyek usaha kecil siswa.',
            'prospek_studi' => 'Manajer usaha, spesialis pemasaran digital, analis bisnis, praktisi SDM, dan wirausaha.',
        ],
        [
            'id' => 'akuntansi',
            'nama' => 'Akuntansi & Keuangan Syariah',
            'rumpun' => 'Ekonomi & Keuangan',
            'tipe' => ['C', 'E'],
            'ruang_lingkup' => 'Mempelajari pencatatan akuntansi, pelaporan keuangan, audit, perpajakan, serta prinsip tata kelola keuangan syariah maupun konvensional.',
            'mapel_pendukung' => 'Ekonomi dan Matematika.',
            'jalur_persiapan' => 'SMK Akuntansi/Perbankan atau SMA/MA dengan mapel pilihan Ekonomi dan Matematika.',
            'prospek_studi' => 'Akuntan, auditor, konsultan pajak, analis kredit perbankan, dan pengelola keuangan lembaga.',
        ],
    ];
}

function cari_jurusan(string $id): ?array
{
    foreach (data_jurusan() as $j) {
        if ($j['id'] === $id) {
            return $j;
        }
    }
    return null;
}
