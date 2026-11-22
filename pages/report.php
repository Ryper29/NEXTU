<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/scoring.php';
require_once __DIR__ . '/../includes/report_partial.php';

$user = require_siswa();
$rapor = ambil_rapor_siswa((int)$user['id_pengguna']);

render_header('Rapor Karier Terpadu', 'report');
?>

<div class="stack stack-lg">
  <div class="page-header no-print" style="margin-bottom:0">
    <div>
      <h1>Rapor Karier Terpadu</h1>
      <p class="page-subtitle">Ringkasan menyeluruh seluruh aktivitasmu di NEXTU. Kamu bisa mencetak atau menyimpannya sebagai berkas PDF untuk dibawa saat konsultasi Guru BK.</p>
    </div>
    <div class="row">
      <button type="button" class="btn btn-primary" data-print><?= icon_svg('printer', 18) ?><span>Cetak / Simpan PDF</span></button>
      <a href="<?= e(base_url('pages/reflection_eval.php')) ?>" class="btn">Refleksi & Evaluasi</a>
    </div>
  </div>

  <?php render_rapor_terpadu($rapor); ?>
</div>

<?php render_footer('report'); ?>
