# NEXTU (Next You, Better Future)

**NEXTU** adalah aplikasi web interaktif pendukung layanan **Bimbingan dan Konseling (BK) Karier** untuk siswa **SMP kelas VII-IX** dan **SMA kelas X-XII**, dilengkapi **Dashboard Guru BK / Peneliti**, dukungan **mode luring (PWA Offline-First)**, serta **Rapor Karier Terpadu siap cetak (PDF)**.

> NEXTU dirancang sebagai media pendukung layanan BK karier di sekolah (mengacu Permendikbud RI No. 111 Tahun 2014). Aplikasi ini **bukan alat diagnosis psikologis** dan **tidak menggantikan peran profesional Guru BK**.

## Fitur Utama

### Sisi Siswa
1. **Informed Consent (UU PDP No. 27/2022)**: Penjelasan transparan mengenai tujuan aplikasi, kerahasiaan data, akses Guru BK, dan hak penghapusan data sebelum siswa mendaftar atau mengisi instrumen.
2. **Kuesioner Skrining Awal**: Memetakan kebutuhan karier siswa (pengenalan diri, informasi profesi/jurusan, perencanaan, dan dukungan BK) untuk menyarankan prioritas fitur.
3. **Ruang Materi & Materi Pengantar Wajib Sebelum Tes**: Memuat 5 materi pembelajaran bimbingan karier, landasan teori (Donald E. Super, John L. Holland RIASEC, SCCT), nilai keislaman BKPI, serta daftar referensi ilmiah resmi.
4. **Tes Minat Karier Holland (RIASEC) & Refleksi Kemampuan Diri**: Instrumen modular tanpa angka bobot skor pada tampilan siswa, menghasilkan kode 3 huruf RIASEC, grafik 6 tipe, dan catatan refleksi.
5. **Eksplorasi Karier (24 Profesi) & Lembar Perbandingan**: Katalog 24 profesi lintas 6 tipe RIASEC lengkap dengan tugas utama, keterampilan, jalur pendidikan, tempat kerja, prospek kerja, pencarian/filter, serta perbandingan 2 profesi berdampingan.
6. **Rekomendasi Jurusan (16 Jurusan)**: Diurutkan berdasarkan kedekatan profil minat siswa, lengkap dengan mata pelajaran pendukung, jalur persiapan SMP/SMA, dan prospek studi.
7. **Perencanaan Karier & Nilai Keislaman BKPI**: Penyusunan fokus belajar, target jurusan/profesi, langkah konkret dinamis, hambatan dan solusi (SCCT), serta penguatan nilai ikhtiar, tanggung jawab, kejujuran, musyawarah, dan tawakal.
8. **Konsultasi dengan Guru BK**: Checklist kesiapan bahan, usulan jadwal, 12 topik spesifik dalam 4 kategori masalah karier SMP/SMA, serta kotak balasan nyata dari Guru BK.
9. **Rapor Karier Terpadu & Cetak PDF**: Satu halaman ringkasan utuh seluruh fitur yang dapat dicetak atau disimpan sebagai PDF.
10. **Refleksi Akhir & Evaluasi Produk (Nilai NEXTU)**: 5 pertanyaan refleksi akhir dan angket evaluasi 18 pernyataan + 4 pertanyaan terbuka (tanpa angka bobot di tampilan siswa), mendukung opsi pengalihan ke Google Form melalui pengaturan Guru BK.
11. **Mode Luring (PWA) & Lembar Kerja Cetak**: Cache aset melalui Service Worker, penyimpanan draf lokal dengan antrean sinkronisasi otomatis saat kembali online, serta halaman lembar kerja siap cetak untuk penggunaan tanpa internet.

### Sisi Guru BK / Peneliti
- **Dashboard Monitoring**: Ringkasan jumlah siswa, tingkat penyelesaian fitur, antrean konsultasi, dan persentase hasil evaluasi produk.
- **Daftar & Progres Siswa**: Filter berdasarkan jenjang/kelas dan akses langsung ke **Rapor Karier Terpadu** tiap siswa.
- **Manajemen Konsultasi BK**: Melihat pengajuan jadwal dan topik siswa, memperbarui status (`menunggu`, `dijadwalkan`, `selesai`), serta mengirim balasan.
- **Rekap Otomatis Angket Evaluasi (18 Butir)**: Perhitungan otomatis per pernyataan, per aspek, dan persentase keseluruhan (`P = Skor / (N x 18 x 4) x 100%`) beserta 5 kategori interpretasi dan fitur **ekspor CSV** serta pengaturan mode evaluasi (Internal / Google Form).

## Teknologi

- **Backend**: PHP 8+ native dengan PDO (prepared statements), autentikasi session per peran (`siswa` dan `guru_bk`), `password_hash()` Bcrypt, dan proteksi CSRF.
- **Database**: MySQL 8+ / MariaDB (skema tabel dan kolom menggunakan Bahasa Indonesia).
- **Frontend**: HTML5 semantik, CSS3 responsif (Light & Dark mode, mobile-first + desktop sidebar), Vanilla JavaScript, dan PWA Service Worker (`sw.js`).

## Instalasi Lokal (Laragon / XAMPP)

1. Clone atau letakkan proyek di direktori web server, misalnya `D:\laragon\www\NEXTU`.
2. Salin berkas konfigurasi database:
   ```bash
   cp config/database.example.php config/database.local.php
   ```
   Sesuaikan host, nama database (`nextu_db`), username, dan password MySQL di `config/database.local.php`.
3. Import skema database dan data demo melalui MySQL CLI atau phpMyAdmin:
   ```bash
   mysql -u root < database/schema.sql
   mysql -u root < database/seed.sql
   ```
4. Buka aplikasi melalui peramban (misalnya `http://localhost/NEXTU` atau `http://nextu.test` di Laragon).

### Akun Demo Uji Coba

| Peran | Nama Pengguna | Kata Sandi | Keterangan |
|---|---|---|---|
| Guru BK / Peneliti | `gurubk` | `nextu123` | Akses Dashboard Guru BK, Rapor Siswa, Konsultasi, & Rekap Evaluasi |
| Siswa (Progres Lengkap) | `rani` | `nextu123` | SMA Kelas XI, seluruh fitur sudah terisi untuk demo Rapor Terpadu |
| Siswa (Tahap Awal) | `budi` | `nextu123` | SMP Kelas IX, baru menyelesaikan Skrining Awal |

## Mengganti Instrumen Tes Holland atau Skrining

Seluruh pernyataan, skala, dan referensi instrumen disimpan secara modular agar mudah diperbarui tanpa mengubah logika program:
- **Tes Holland (RIASEC)**: `data/holland_items.php`
- **Skrining Awal**: `data/screening_items.php`
- **Angket Evaluasi 18 Butir**: `data/evaluation_items.php`

## Etika, Privasi, & Keamanan

- Folder internal (`config/`, `database/`, `includes/`, `data/`, dan `Referensi/`) diblokir dari akses HTTP melalui `.htaccess`.
- Siswa hanya dapat melihat data miliknya sendiri dan memiliki tombol **Hapus Semua Data Saya** di halaman Profil sesuai prinsip UU PDP No. 27 Tahun 2022.
- Data hasil siswa hanya dapat dilihat oleh siswa yang bersangkutan dan akun **Guru BK / Peneliti** yang berwenang.
