<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/scoring.php';
require_once __DIR__ . '/../includes/report_partial.php';

require_guru_bk();
$idSiswa = (int)($_GET['id'] ?? 0);
$rapor = $idSiswa > 0 ? ambil_rapor_siswa($idSiswa) : null;

if (!$rapor || !$rapor['siswa'] || $rapor['siswa']['peran'] !== 'siswa') {
    set_flash('error', 'Data Rapor Karier siswa tidak ditemukan.');
    redirect('bk/students.php');
}

render_header('Rapor Siswa: ' . $rapor['siswa']['nama_lengkap'], 'bk_students');
?>

<div class="stack stack-lg">
  <div class="page-header no-print" style="margin-bottom:0">
    <div>
      <h1>Rapor Karier Siswa</h1>
      <p class="page-subtitle">Tampilan khusus Guru BK / Peneliti untuk keperluan pendampingan layanan BK karier (bersifat rahasia).</p>
    </div>
    <div class="row">
      <a href="<?= e(base_url('bk/students.php')) ?>" class="btn btn-sm">Kembali ke Daftar Siswa</a>
      <button type="button" class="btn btn-primary btn-sm" data-print><?= icon_svg('printer', 16) ?><span>Cetak / Simpan PDF</span></button>
    </div>
  </div>

  <?php render_rapor_terpadu($rapor); ?>
</div>

<?php render_footer('bk_students'); ?>
