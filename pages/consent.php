<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';

$user = current_user();
if ($user && $user['peran'] === 'guru_bk') {
    redirect('bk/dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Sesi formulir kedaluwarsa. Silakan ulangi kembali.';
    } elseif (empty($_POST['setuju_consent'])) {
        $error = 'Silakan beri tanda centang pada pernyataan persetujuan sebelum melanjutkan.';
    } else {
        $waktu = date('Y-m-d H:i:s');
        $_SESSION['consent_disetujui_pada'] = $waktu;

        if ($user && $user['peran'] === 'siswa') {
            $upd = db()->prepare('UPDATE pengguna SET persetujuan_pada = ?, versi_persetujuan = ? WHERE id_pengguna = ?');
            $upd->execute([$waktu, '1.0', (int)$user['id_pengguna']]);
            set_flash('ok', 'Terima kasih, persetujuan informasi telah tercatat.');
            redirect('pages/screening.php');
        }

        set_flash('ok', 'Persetujuan informasi tercatat. Silakan masuk atau buat akun siswa.');
        redirect('pages/login.php?tab=daftar');
    }
}

render_header('Persetujuan Informasi (Informed Consent)', '', false);
?>

<div class="container-narrow" style="margin:0 auto">
  <div class="stack">
    <div class="page-header" style="margin-bottom:4px">
      <div>
        <h1>Persetujuan Informasi (Informed Consent)</h1>
        <p class="page-subtitle">Baca informasi berikut dengan saksama sebelum menggunakan aplikasi NEXTU.</p>
      </div>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-error" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="card card-accent stack">
      <div>
        <h3>1. Tujuan Aplikasi</h3>
        <p>
          NEXTU (Next You, Better Future) adalah media pendukung layanan Bimbingan dan Konseling (BK) Karier untuk membantu siswa
          SMP kelas VII-IX dan SMA kelas X-XII mengenali minat, mengeksplorasi profesi dan jurusan, menyusun rencana karier,
          serta mempersiapkan konsultasi dengan Guru BK.
        </p>
      </div>

      <div>
        <h3>2. Sifat Sukarela & Batasan Layanan</h3>
        <p>
          Pengisian seluruh instrumen bersifat sukarela dan digunakan untuk kepentingan bimbingan karier. Hasil skrining,
          Tes Minat Holland (RIASEC), maupun rekomendasi jurusan <strong>bukan diagnosis psikologis</strong>, bukan penetapan bakat mutlak,
          dan <strong>tidak menggantikan peran Guru BK</strong>.
        </p>
      </div>

      <div>
        <h3>3. Jenis Data yang Dikumpulkan</h3>
        <ul>
          <li>Identitas singkat akun: nama atau inisial, nama pengguna, jenjang kelas, dan nama sekolah.</li>
          <li>Jawaban kuesioner skrining awal, Tes Minat Holland (RIASEC), dan lembar refleksi diri.</li>
          <li>Catatan eksplorasi profesi, jurusan favorit, draf rencana karier, pengajuan konsultasi BK, refleksi akhir, dan evaluasi aplikasi.</li>
        </ul>
        <p class="small muted">Mohon tidak menuliskan informasi sensitif yang tidak diperlukan seperti alamat rumah lengkap, nomor KTP/KK, atau kata sandi akun lain.</p>
      </div>

      <div>
        <h3>4. Kerahasiaan & Siapa yang Dapat Melihat Hasilmu</h3>
        <p>
          Hasil tes, refleksi, rencana karier, dan catatan konsultasimu <strong>bersifat rahasia</strong>. Data tersebut
          <strong>hanya dapat dilihat oleh dirimu sendiri</strong> (melalui akunmu) dan <strong>Guru BK / Peneliti yang berwenang</strong>
          melalui Dashboard Guru BK untuk keperluan pendampingan layanan. Siswa lain tidak dapat melihat datamu.
        </p>
      </div>

      <div>
        <h3>5. Hak Privasi & Penghapusan Data (UU PDP No. 27 Tahun 2022)</h3>
        <p>
          Mengacu pada Undang-Undang RI Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi dan panduan perlindungan anak digital
          (UNICEF, 2025), kamu berhak meninjau, mencetak, memperbarui, maupun <strong>menghapus seluruh data pribadimu kapan saja</strong>
          melalui menu <em>Profil & Privasi</em>. Bagi siswa berusia di bawah 18 tahun, keterlibatan atau persetujuan orang tua/wali dan sekolah tetap diperhatikan sesuai ketentuan layanan BK di sekolah.
        </p>
      </div>

      <hr class="divider">

      <form method="post" class="stack" novalidate>
        <?= csrf_field() ?>
        <div class="field" style="gap:4px">
          <label class="checkbox-row">
            <input type="checkbox" name="setuju_consent" value="1" required>
            <span>
              Saya telah membaca dan memahami tujuan, kerahasiaan, batasan layanan, serta hak privasi data pada aplikasi NEXTU,
              dan saya bersedia mengikuti kegiatan bimbingan karier ini secara sukarela.
            </span>
          </label>
          <span class="field-error">Centang pernyataan persetujuan terlebih dahulu.</span>
        </div>

        <div class="row between" style="margin-top:6px">
          <a href="<?= e(base_url('index.php')) ?>" class="btn btn-ghost">Kembali</a>
          <button type="submit" class="btn btn-primary">Setuju dan Lanjutkan</button>
        </div>
      </form>
    </div>

    <details class="ref-box">
      <summary>Dasar Hukum & Referensi Etika</summary>
      <ul>
        <li>Undang-Undang Republik Indonesia Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi.</li>
        <li>Peraturan Menteri Pendidikan dan Kebudayaan RI Nomor 111 Tahun 2014 tentang Bimbingan dan Konseling pada Pendidikan Dasar dan Pendidikan Menengah.</li>
        <li>UNICEF Office of Research - Innocenti (2025). Guidance on AI and Children: Version 3.0.</li>
      </ul>
    </details>
  </div>
</div>

<?php render_footer('', false); ?>
