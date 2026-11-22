<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

// Jika sudah login, langsung arahkan ke beranda sesuai peran
if (is_logged_in()) {
    redirect(is_guru_bk() ? 'bk/dashboard.php' : 'pages/home.php');
}

render_header('Beranda Pembuka', '', false);
?>

<section class="stack stack-lg">
  <div class="card">
    <div class="landing-hero">
      <div class="stack">
        <div class="small text-accent">Media Interaktif Bimbingan dan Konseling Karier</div>
        <h1>NEXTU: Next You, Better Future</h1>
        <p style="font-size:1.05rem">
          Ruang eksplorasi karier untuk siswa <strong>SMP kelas VII-IX</strong> dan <strong>SMA kelas X-XII</strong>.
          Kenali minat dan kemampuanmu, jelajahi 24 profesi dan 16 jurusan, susun rencana masa depan secara bertahap,
          serta diskusikan hasilnya bersama Guru BK.
        </p>
        <div class="row" style="margin-top:4px">
          <a href="<?= e(base_url('pages/consent.php')) ?>" class="btn btn-primary">Mulai Sekarang</a>
          <a href="<?= e(base_url('pages/login.php')) ?>" class="btn">Sudah Punya Akun / Guru BK</a>
        </div>
        <div class="small muted">
          Bukan alat diagnosis psikologis dan tidak menggantikan peran Guru BK (Permendikbud RI No. 111 Tahun 2014).
        </div>
      </div>

      <div class="card" style="background:var(--surface-subtle);box-shadow:none">
        <div class="nexi-box">
          <?= nexi_svg('happy', 76) ?>
          <div>
            <h3 style="margin-bottom:4px">Halo, saya Nexi!</h3>
            <p class="small">Saya siap menemanimu mengenali potensi diri dan merencanakan pendidikan serta karier secara tenang.</p>
          </div>
        </div>
        <hr class="divider">
        <div class="small muted">
          Mendukung akses luring (PWA) dan tersedia
          <a href="<?= e(base_url('pages/offline_worksheets.php')) ?>">Lembar Kerja Cetak Luring</a>
          apabila koneksi internet terbatas.
        </div>
      </div>
    </div>
  </div>

  <div class="card">
    <h2>Petunjuk Penggunaan NEXTU</h2>
    <p class="small muted">Diadaptasi dari Modul Bimbingan Karier NEXTU (Bab I.A):</p>
    <ol>
      <li>Baca lembar persetujuan informasi (Informed Consent) dan materi pengantar sebelum mengerjakan instrumen.</li>
      <li>Jawab kuesioner skrining, tes minat, dan refleksi sesuai keadaan dirimu sendiri. Tidak ada jawaban yang harus sama dengan teman.</li>
      <li>Gunakan hasil tes minat sebagai bahan awal untuk mengeksplorasi pilihan, bukan sebagai label tetap tentang kemampuan diri.</li>
      <li>Bandingkan minimal dua pilihan profesi atau jurusan dengan mempertimbangkan minat, kemampuan, syarat masuk, biaya, lokasi, dan dukungan keluarga.</li>
      <li>Diskusikan hasil Rapor Karier Terpadu bersama Guru BK dan orang tua atau wali.</li>
      <li>Jaga kerahasiaan akun dan kata sandimu; hasilmu hanya dapat diakses oleh dirimu sendiri dan Guru BK yang berwenang.</li>
    </ol>
  </div>

  <div class="grid-3">
    <div class="card">
      <h3>Kenali Minat & Bakat</h3>
      <p class="small">Dilengkapi materi pengantar teori Donald E. Super, John L. Holland (RIASEC), dan SCCT beserta referensi ilmiah sebelum tes dimulai.</p>
    </div>
    <div class="card">
      <h3>24 Profesi & 16 Jurusan</h3>
      <p class="small">Pelajari tugas harian, keterampilan, jalur pendidikan SMP/SMA/PT, prospek kerja, dan bandingkan 2 profesi secara langsung.</p>
    </div>
    <div class="card">
      <h3>Rapor Terpadu & Konsultasi BK</h3>
      <p class="small">Seluruh hasil terangkum dalam satu Rapor Karier siap cetak (PDF) dan terhubung langsung dengan Dashboard Guru BK.</p>
    </div>
  </div>
</section>

<?php render_footer('', false); ?>
