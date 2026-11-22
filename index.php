<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

if (is_logged_in()) {
    redirect(is_guru_bk() ? 'bk/dashboard.php' : 'pages/home.php');
}

render_header('Beranda Pembuka', '', false);
?>

<section class="stack stack-lg">
  <div class="hero-nextu">
    <svg class="hero-hills" viewBox="0 0 400 120" preserveAspectRatio="none" aria-hidden="true">
      <path d="M0 70Q60 20 130 60T260 50T400 40V120H0z" fill="#2E63C4"/>
      <path d="M0 95Q80 55 160 90T320 80T400 85V120H0z" fill="#4A82E6"/>
      <path d="M0 110Q100 85 200 105T400 100V120H0z" fill="#9CC7FF"/>
    </svg>
    <div class="landing-hero" style="position:relative;z-index:1;width:100%">
      <div class="stack">
        <div class="row" style="gap:10px">
          <img src="<?= e(asset_url('assets/img/logo.svg')) ?>" alt="" width="48" height="48">
          <div>
            <div style="font-family:var(--font-display);font-weight:800;font-size:1.75rem;line-height:1;letter-spacing:0.06em">NEXTU</div>
            <div class="small" style="opacity:0.95;font-weight:800">Next You, Better Future</div>
          </div>
        </div>
        <h1 style="margin:0">Kenali potensimu, raih masa depanmu!</h1>
        <p style="font-size:1.02rem">
          Media interaktif Bimbingan dan Konseling Karier untuk siswa <strong>SMP kelas VII-IX</strong> dan <strong>SMA kelas X-XII</strong>.
          Kenali minat-bakatmu, jelajahi 24 profesi dan 16 jurusan, susun rencana karier, lalu diskusikan bersama Guru BK.
        </p>
        <div class="row" style="margin-top:4px">
          <a href="<?= e(base_url('pages/login.php?tab=daftar')) ?>" class="btn btn-sun">Mulai Sekarang</a>
          <a href="<?= e(base_url('pages/login.php')) ?>" class="btn">Masuk Akun / Guru BK</a>
        </div>
      </div>

      <div style="display:flex;flex-direction:column;align-items:center;text-align:center;gap:10px">
        <?= nexi_svg('cheer', 132) ?>
        <div class="bubble" style="color:var(--text);text-align:left">
          Halo! Aku <strong>Nexi</strong>. Yuk rencanakan pendidikan dan kariermu dengan tenang bersama NEXTU!
        </div>
      </div>
    </div>
  </div>

  <div class="feature-grid">
    <div class="feature-card c-green">
      <span class="feature-badge"><?= icon_svg('clipboard', 26) ?></span>
      <div class="feature-card-body">
        <h3>Materi & Tes Minat Holland</h3>
        <p>Materi pengantar Super, Holland RIASEC, & SCCT lengkap dengan referensi ilmiah sebelum tes dimulai.</p>
      </div>
    </div>
    <div class="feature-card c-blue">
      <span class="feature-badge"><?= icon_svg('briefcase', 26) ?></span>
      <div class="feature-card-body">
        <h3>Eksplorasi 24 Profesi</h3>
        <p>Kenali tugas harian, keterampilan, jalur pendidikan, dan prospek kerja serta bandingkan 2 profesi.</p>
      </div>
    </div>
    <div class="feature-card c-purple">
      <span class="feature-badge"><?= icon_svg('cap', 26) ?></span>
      <div class="feature-card-body">
        <h3>Rekomendasi 16 Jurusan</h3>
        <p>Rekomendasi bidang studi termasuk BKPI yang tersusun otomatis sesuai profil minatmu.</p>
      </div>
    </div>
    <div class="feature-card c-orange">
      <span class="feature-badge"><?= icon_svg('calendar', 26) ?></span>
      <div class="feature-card-body">
        <h3>Perencanaan & Rapor PDF</h3>
        <p>Susun langkah konkret, penguatan nilai keislaman, konsultasi Guru BK, dan cetak Rapor Karier Terpadu.</p>
      </div>
    </div>
  </div>

  <div class="card">
    <h2>Petunjuk Penggunaan NEXTU</h2>
    <p class="small muted">Mengacu pada Modul Bimbingan Karier NEXTU (Bab I.A):</p>
    <ol>
      <li>Baca persetujuan informasi (Informed Consent) saat mendaftar dan pelajari materi pengantar sebelum mengerjakan tes.</li>
      <li>Jawab skrining, tes minat, dan refleksi sesuai keadaan dirimu sendiri. Tidak ada jawaban benar atau salah.</li>
      <li>Gunakan hasil tes sebagai bahan awal eksplorasi, bukan diagnosis psikologis atau label tetap.</li>
      <li>Bandingkan minimal dua profesi atau jurusan dengan mempertimbangkan minat, kemampuan, syarat masuk, biaya, lokasi, dan dukungan keluarga.</li>
      <li>Diskusikan Rapor Karier Terpadu bersama Guru BK dan orang tua atau wali.</li>
      <li>Jaga privasi akunmu. Jika internet terbatas, aplikasi mendukung mode luring (PWA) dan tersedia <a href="<?= e(base_url('pages/offline_worksheets.php')) ?>">Lembar Kerja Cetak Luring</a>.</li>
    </ol>
  </div>
</section>

<?php render_footer('', false); ?>
