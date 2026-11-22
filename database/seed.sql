-- Data Demo Awal Aplikasi NEXTU (Next You, Better Future)
-- Password seluruh akun demo: nextu123
-- Hash bcrypt valid untuk 'nextu123': $2y$12$vG.xMbuZDkGUt.GBAmy.5uKnsG7CNtWOiYsbTd/mAlveizC9Phv.y

USE `nextu_db`;

INSERT INTO `pengguna` (`peran`, `nama_lengkap`, `nama_pengguna`, `kata_sandi_hash`, `jenjang_kelas`, `asal_sekolah`, `persetujuan_pada`, `versi_persetujuan`) VALUES
  ('guru_bk', 'Ibu Sari Lestari, S.Pd.', 'gurubk', '$2y$12$vG.xMbuZDkGUt.GBAmy.5uKnsG7CNtWOiYsbTd/mAlveizC9Phv.y', NULL, 'SMA Mitra NEXTU Lampung', NOW(), '1.0'),
  ('siswa', 'Rani Pratama', 'rani', '$2y$12$vG.xMbuZDkGUt.GBAmy.5uKnsG7CNtWOiYsbTd/mAlveizC9Phv.y', 'SMA Kelas XI', 'SMA Mitra NEXTU Lampung', NOW(), '1.0'),
  ('siswa', 'Budi Santoso', 'budi', '$2y$12$vG.xMbuZDkGUt.GBAmy.5uKnsG7CNtWOiYsbTd/mAlveizC9Phv.y', 'SMP Kelas IX', 'SMP Mitra NEXTU Lampung', NOW(), '1.0')
ON DUPLICATE KEY UPDATE `nama_lengkap` = VALUES(`nama_lengkap`);

-- Data contoh lengkap untuk siswa 'rani' agar Rapor Karier & Dashboard Guru BK langsung dapat diuji
SET @id_rani = (SELECT `id_pengguna` FROM `pengguna` WHERE `nama_pengguna` = 'rani' LIMIT 1);
SET @id_budi = (SELECT `id_pengguna` FROM `pengguna` WHERE `nama_pengguna` = 'budi' LIMIT 1);
SET @id_guru = (SELECT `id_pengguna` FROM `pengguna` WHERE `nama_pengguna` = 'gurubk' LIMIT 1);

INSERT INTO `hasil_skrining` (`id_pengguna`, `jawaban_json`, `skor_area_json`, `area_prioritas_json`, `ringkasan_rekomendasi`)
VALUES (
  @id_rani,
  '[3,3,4,3,3,3,2,3]',
  '{"kenali_diri":75,"eksplorasi_info":87.5,"perencanaan":75,"dukungan_bk":62.5}',
  '["eksplorasi_info","kenali_diri","perencanaan"]',
  'Berdasarkan jawaban skrining awal, fokus pendampingan yang paling disarankan untukmu saat ini meliputi: Informasi Profesi dan Pilihan Jurusan, Pengenalan Minat dan Kemampuan Diri, Penyusunan Rencana dan Langkah Karier.'
) ON DUPLICATE KEY UPDATE `ringkasan_rekomendasi` = VALUES(`ringkasan_rekomendasi`);

INSERT INTO `hasil_tes_holland` (`id_pengguna`, `versi_instrumen`, `jawaban_json`, `skor_riasec_json`, `kode_minat`, `refleksi_keunggulan`, `refleksi_pencapaian`, `refleksi_pengembangan`)
VALUES (
  @id_rani,
  'holland-riasec-30-onet-adaptasi-v1',
  '[2,3,4,4,3,2,2,3,3,4,3,3,2,4,3,4,3,2,2,3,4,4,2,3,2,3,3,4,3,2]',
  '{"R":10,"I":16,"A":17,"S":20,"E":14,"C":12}',
  'SAI',
  'Saya sabar mendengarkan teman yang sedang bercerita dan senang membantu mereka memahami pelajaran.',
  'Pernah menjadi koordinator kegiatan konselor sebaya di sekolah dan membantu lomba poster edukasi.',
  'Ingin melatih keberanian berbicara di depan forum besar dan memahami jalur seleksi masuk PTN.'
) ON DUPLICATE KEY UPDATE `kode_minat` = VALUES(`kode_minat`);

INSERT INTO `eksplorasi_karier` (`id_pengguna`, `profesi_dilihat_json`, `profesi_dibandingkan_json`, `penilaian_profesi_json`, `pertanyaan_untuk_bk`)
VALUES (
  @id_rani,
  '["guru-bk","psikolog","desainer-grafis"]',
  '["guru-bk","psikolog"]',
  '{"guru-bk":5,"psikolog":4}',
  'Apa perbedaan jalur studi antara S1 BKPI dengan S1 Psikologi untuk bisa langsung mendampingi siswa di sekolah?'
) ON DUPLICATE KEY UPDATE `pertanyaan_untuk_bk` = VALUES(`pertanyaan_untuk_bk`);

INSERT IGNORE INTO `jurusan_tersimpan` (`id_pengguna`, `kode_jurusan`) VALUES
  (@id_rani, 'bkpi'),
  (@id_rani, 'psikologi');

INSERT INTO `rencana_karier` (
  `id_pengguna`, `fokus_belajar`, `pilihan_jurusan`, `target_karier`, `alasan_pilihan`,
  `langkah_konkret_json`, `waktu_pelaksanaan`, `keterampilan_dikembangkan`, `sumber_bantuan`,
  `hambatan`, `cara_mengatasi`, `jadwal_tinjau_ulang`, `komitmen_nilai_islami`
) VALUES (
  @id_rani,
  'Menjaga nilai rapor Bahasa Indonesia, Sosiologi, dan PAI tetap stabil serta aktif di PIK-R sekolah.',
  'Bimbingan dan Konseling Pendidikan Islam (BKPI)',
  'Guru BK / Konselor Pendidikan',
  'Saya ingin membantu remaja mengenali potensinya dan merasa lebih tenang saat menghadapi kebingungan masa depan.',
  '["Membaca syarat masuk prodi BKPI dan Psikologi di laman resmi kampus","Berdiskusi dengan Guru BK tentang perbedaan jalur SNBP dan SNBT","Mengikuti pelatihan komunikasi empatik bersama ekstrakurikuler sekolah"]',
  '1 semester',
  'Mendengar aktif, komunikasi di depan umum, dan literasi informasi pendidikan',
  'Guru BK, orang tua, wali kelas, dan kakak tingkat alumni',
  'Masih ragu apakah orang tua lebih menyetujui jurusan kesehatan dibanding konseling',
  'Menunjukkan Rapor Karier NEXTU dan berdiskusi secara santun dengan orang tua didampingi masukan Guru BK',
  'Tiap bulan',
  'Berusaha jujur mengenali kemampuan (ikhtiar), bermusyawarah dengan orang tua, dan bertawakal.'
) ON DUPLICATE KEY UPDATE `target_karier` = VALUES(`target_karier`);

INSERT INTO `konsultasi_bk` (
  `id_pengguna`, `hari_usulan`, `waktu_usulan`, `topik_json`, `pesan_siswa`,
  `kesiapan_bahan_json`, `status_konsultasi`, `balasan_guru_bk`, `id_guru_penanggap`
)
SELECT
  @id_rani,
  'Rabu',
  'Jam istirahat',
  '["Bingung membandingkan beberapa pilihan jurusan perguruan tinggi atau jalur vokasi","Perbedaan pilihan jurusan atau karier antara saya dan orang tua atau keluarga"]',
  'Bu Sari, saya ingin berdiskusi tentang perbandingan prodi BKPI dan Psikologi serta cara menjelaskannya ke orang tua.',
  '{"skrining":true,"holland":true,"eksplorasi":true,"rencana":true}',
  'dijadwalkan',
  'Halo Rani, hasil eksplorasimu sudah sangat baik. Mari kita bertemu hari Rabu pukul 10.00 WIB di ruang BK ya. Bawa Rapor Karier NEXTU-mu supaya bisa kita bahas bersama.',
  @id_guru
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `konsultasi_bk` WHERE `id_pengguna` = @id_rani);

INSERT INTO `refleksi_akhir` (`id_pengguna`, `jawaban_json`)
VALUES (
  @id_rani,
  '["Ternyata minat terkuat saya ada di bidang membantu orang lain (Social) dan berkarya (Artistic).","Bimbingan dan Konseling Pendidikan Islam serta Psikologi karena dekat dengan kebiasaan saya mendengarkan teman.","Syarat jalur masuk SNBP/SNBT, biaya kuliah, dan peluang beasiswa.","Menemui Ibu Sari di ruang BK sesuai jadwal hari Rabu dan mencari brosur resmi kampus.","Guru BK dan kedua orang tua saya."]'
) ON DUPLICATE KEY UPDATE `jawaban_json` = VALUES(`jawaban_json`);

INSERT INTO `evaluasi_aplikasi` (`id_pengguna`, `jawaban_skala_json`, `jawaban_terbuka_json`, `total_skor`, `persentase`, `kategori`)
VALUES (
  @id_rani,
  '[4,4,4,4,3,4,4,4,3,4,4,4,4,3,4,4,4,4]',
  '["Fitur Rapor Karier Terpadu dan Perbandingan Profesi sangat membantu.","Awalnya sempat ragu mengisi tes minat, tetapi materi pengantarnya membuat lebih paham.","Bisa ditambah info beasiswa sekolah dan kuliah.","Tampilannya sudah enak dibaca di HP dan jelas."]',
  69,
  95.83,
  'Sangat Baik'
) ON DUPLICATE KEY UPDATE `total_skor` = VALUES(`total_skor`);

-- Data skrining awal untuk siswa 'budi'
INSERT INTO `hasil_skrining` (`id_pengguna`, `jawaban_json`, `skor_area_json`, `area_prioritas_json`, `ringkasan_rekomendasi`)
VALUES (
  @id_budi,
  '[4,3,4,4,3,3,2,2]',
  '{"kenali_diri":87.5,"eksplorasi_info":100,"perencanaan":75,"dukungan_bk":50}',
  '["eksplorasi_info","kenali_diri","perencanaan"]',
  'Berdasarkan jawaban skrining awal, fokus pendampingan yang paling disarankan untukmu saat ini meliputi: Informasi Profesi dan Pilihan Jurusan, Pengenalan Minat dan Kemampuan Diri, Penyusunan Rencana dan Langkah Karier.'
) ON DUPLICATE KEY UPDATE `ringkasan_rekomendasi` = VALUES(`ringkasan_rekomendasi`);
