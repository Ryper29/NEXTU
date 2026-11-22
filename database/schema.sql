-- Skema Basis Data Aplikasi NEXTU (Next You, Better Future)
-- Seluruh nama tabel dan kolom menggunakan Bahasa Indonesia.
-- Kompatibel dengan MySQL 8.0+ / MariaDB 10.4+

CREATE DATABASE IF NOT EXISTS `nextu_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `nextu_db`;

CREATE TABLE IF NOT EXISTS `pengguna` (
  `id_pengguna` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `peran` ENUM('siswa', 'guru_bk') NOT NULL DEFAULT 'siswa',
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `nama_pengguna` VARCHAR(100) NOT NULL,
  `kata_sandi_hash` VARCHAR(255) NOT NULL,
  `jenjang_kelas` VARCHAR(40) NULL,
  `asal_sekolah` VARCHAR(120) NULL,
  `persetujuan_pada` DATETIME NULL,
  `versi_persetujuan` VARCHAR(20) NULL DEFAULT '1.0',
  `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengguna`),
  UNIQUE KEY `uq_pengguna_nama_pengguna` (`nama_pengguna`),
  KEY `idx_pengguna_peran` (`peran`),
  KEY `idx_pengguna_kelas` (`jenjang_kelas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `hasil_skrining` (
  `id_skrining` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pengguna` INT UNSIGNED NOT NULL,
  `jawaban_json` JSON NOT NULL,
  `skor_area_json` JSON NOT NULL,
  `area_prioritas_json` JSON NOT NULL,
  `ringkasan_rekomendasi` TEXT NULL,
  `selesai_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_skrining`),
  UNIQUE KEY `uq_skrining_pengguna` (`id_pengguna`),
  CONSTRAINT `fk_skrining_pengguna`
    FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `hasil_tes_holland` (
  `id_tes` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pengguna` INT UNSIGNED NOT NULL,
  `versi_instrumen` VARCHAR(80) NOT NULL,
  `jawaban_json` JSON NOT NULL,
  `skor_riasec_json` JSON NOT NULL,
  `kode_minat` CHAR(3) NOT NULL,
  `refleksi_keunggulan` TEXT NULL,
  `refleksi_pencapaian` TEXT NULL,
  `refleksi_pengembangan` TEXT NULL,
  `selesai_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_tes`),
  UNIQUE KEY `uq_tes_holland_pengguna` (`id_pengguna`),
  CONSTRAINT `fk_tes_holland_pengguna`
    FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `eksplorasi_karier` (
  `id_eksplorasi` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pengguna` INT UNSIGNED NOT NULL,
  `profesi_dilihat_json` JSON NOT NULL,
  `profesi_dibandingkan_json` JSON NOT NULL,
  `penilaian_profesi_json` JSON NOT NULL,
  `pertanyaan_untuk_bk` TEXT NULL,
  `diperbarui_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_eksplorasi`),
  UNIQUE KEY `uq_eksplorasi_pengguna` (`id_pengguna`),
  CONSTRAINT `fk_eksplorasi_pengguna`
    FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `jurusan_tersimpan` (
  `id_simpan_jurusan` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pengguna` INT UNSIGNED NOT NULL,
  `kode_jurusan` VARCHAR(50) NOT NULL,
  `disimpan_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_simpan_jurusan`),
  UNIQUE KEY `uq_jurusan_pengguna_kode` (`id_pengguna`, `kode_jurusan`),
  CONSTRAINT `fk_jurusan_pengguna`
    FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `rencana_karier` (
  `id_rencana` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pengguna` INT UNSIGNED NOT NULL,
  `fokus_belajar` TEXT NULL,
  `pilihan_jurusan` VARCHAR(160) NULL,
  `target_karier` VARCHAR(160) NULL,
  `alasan_pilihan` TEXT NULL,
  `langkah_konkret_json` JSON NOT NULL,
  `waktu_pelaksanaan` VARCHAR(60) NULL,
  `keterampilan_dikembangkan` VARCHAR(255) NULL,
  `sumber_bantuan` VARCHAR(255) NULL,
  `hambatan` TEXT NULL,
  `cara_mengatasi` TEXT NULL,
  `jadwal_tinjau_ulang` VARCHAR(60) NULL,
  `komitmen_nilai_islami` VARCHAR(255) NULL,
  `diperbarui_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_rencana`),
  UNIQUE KEY `uq_rencana_pengguna` (`id_pengguna`),
  CONSTRAINT `fk_rencana_pengguna`
    FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `konsultasi_bk` (
  `id_konsultasi` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pengguna` INT UNSIGNED NOT NULL,
  `hari_usulan` VARCHAR(30) NULL,
  `waktu_usulan` VARCHAR(60) NULL,
  `topik_json` JSON NOT NULL,
  `pesan_siswa` TEXT NULL,
  `kesiapan_bahan_json` JSON NOT NULL,
  `status_konsultasi` ENUM('menunggu', 'dijadwalkan', 'selesai') NOT NULL DEFAULT 'menunggu',
  `balasan_guru_bk` TEXT NULL,
  `id_guru_penanggap` INT UNSIGNED NULL,
  `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_konsultasi`),
  KEY `idx_konsultasi_pengguna` (`id_pengguna`),
  KEY `idx_konsultasi_status` (`status_konsultasi`),
  CONSTRAINT `fk_konsultasi_pengguna`
    FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_konsultasi_guru`
    FOREIGN KEY (`id_guru_penanggap`) REFERENCES `pengguna` (`id_pengguna`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `refleksi_akhir` (
  `id_refleksi` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pengguna` INT UNSIGNED NOT NULL,
  `jawaban_json` JSON NOT NULL,
  `diperbarui_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_refleksi`),
  UNIQUE KEY `uq_refleksi_pengguna` (`id_pengguna`),
  CONSTRAINT `fk_refleksi_pengguna`
    FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `evaluasi_aplikasi` (
  `id_evaluasi` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pengguna` INT UNSIGNED NOT NULL,
  `jawaban_skala_json` JSON NOT NULL,
  `jawaban_terbuka_json` JSON NOT NULL,
  `total_skor` SMALLINT UNSIGNED NOT NULL,
  `persentase` DECIMAL(5,2) NOT NULL,
  `kategori` VARCHAR(30) NOT NULL,
  `dikirim_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_evaluasi`),
  UNIQUE KEY `uq_evaluasi_pengguna` (`id_pengguna`),
  CONSTRAINT `fk_evaluasi_pengguna`
    FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pengaturan_aplikasi` (
  `kunci_pengaturan` VARCHAR(60) NOT NULL,
  `nilai_pengaturan` TEXT NULL,
  `diperbarui_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`kunci_pengaturan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `pengaturan_aplikasi` (`kunci_pengaturan`, `nilai_pengaturan`) VALUES
  ('mode_evaluasi', 'internal'),
  ('tautan_gform_evaluasi', ''),
  ('nama_sekolah_default', 'SMP / SMA Mitra NEXTU')
ON DUPLICATE KEY UPDATE `nilai_pengaturan` = VALUES(`nilai_pengaturan`);
