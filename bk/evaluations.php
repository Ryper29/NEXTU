<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/scoring.php';
require_once __DIR__ . '/../data/evaluation_items.php';

require_guru_bk();
$pdo = db();
$evalData = data_evaluasi();

// Simpan pengaturan mode evaluasi (Internal vs Google Form - Catatan General No. 8)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf() && ($_POST['aksi'] ?? '') === 'simpan_mode_evaluasi') {
    $mode = ($_POST['mode_evaluasi'] ?? 'internal') === 'gform' ? 'gform' : 'internal';
    $url = trim((string)($_POST['tautan_gform_evaluasi'] ?? ''));
    if ($mode === 'gform' && $url !== '' && !filter_var($url, FILTER_VALIDATE_URL)) {
        set_flash('error', 'Format tautan Google Form tidak valid (harus diawali https://).');
    } else {
        set_setting('mode_evaluasi', $mode);
        set_setting('tautan_gform_evaluasi', $url);
        set_flash('ok', 'Pengaturan metode evaluasi produk berhasil diperbarui.');
    }
    redirect('bk/evaluations.php');
}

$rows = $pdo->query(
    "SELECT e.*, p.nama_lengkap, p.jenjang_kelas, p.asal_sekolah
     FROM evaluasi_aplikasi e
     JOIN pengguna p ON p.id_pengguna = e.id_pengguna
     ORDER BY e.dikirim_pada DESC"
)->fetchAll();

// Ekspor CSV (UTF-8 BOM untuk Excel)
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="rekap-evaluasi-nextu-' . date('Ymd') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    $header = ['Nama Siswa', 'Kelas', 'Sekolah', 'Tanggal'];
    for ($i = 1; $i <= 18; $i++) $header[] = 'P' . $i;
    $header = array_merge($header, ['Total Skor', 'Persentase (%)', 'Kategori', 'Saran 1', 'Saran 2', 'Saran 3', 'Saran 4']);
    fputcsv($out, $header);
    foreach ($rows as $r) {
        $sk = json_decode_arr($r['jawaban_skala_json']);
        $op = json_decode_arr($r['jawaban_terbuka_json']);
        $line = [$r['nama_lengkap'], $r['jenjang_kelas'], $r['asal_sekolah'], $r['dikirim_pada']];
        for ($i = 0; $i < 18; $i++) $line[] = (int)($sk[$i] ?? 0);
        $line[] = (int)$r['total_skor'];
        $line[] = (float)$r['persentase'];
        $line[] = $r['kategori'];
        for ($j = 0; $j < 4; $j++) $line[] = (string)($op[$j] ?? '');
        fputcsv($out, $line);
    }
    fclose($out);
    exit;
}

$N = count($rows);
$skorPerItem = array_fill(0, 18, 0);
$totalSkorSemua = 0;

foreach ($rows as $r) {
    $sk = json_decode_arr($r['jawaban_skala_json']);
    for ($i = 0; $i < 18; $i++) {
        $v = (int)($sk[$i] ?? 0);
        $skorPerItem[$i] += $v;
        $totalSkorSemua += $v;
    }
}

$skorMaksSemua = $N * 18 * 4;
$persenKeseluruhan = $N > 0 ? round(($totalSkorSemua / $skorMaksSemua) * 100, 2) : 0.0;
$kategoriKeseluruhan = $N > 0 ? kategori_evaluasi($persenKeseluruhan) : '-';

$modeEvaluasi = get_setting('mode_evaluasi', 'internal');
$tautanGform = get_setting('tautan_gform_evaluasi', '');

render_header('Rekap Evaluasi Produk NEXTU', 'bk_evaluations');
?>

<div class="stack stack-lg">
  <div class="page-header" style="margin-bottom:0">
    <div>
      <h1>Rekap Angket Evaluasi Produk (18 Butir)</h1>
      <p class="page-subtitle">Perhitungan otomatis sesuai rumus Proposal BAB IV: P = (Total Skor / (N x 18 x 4)) x 100%. Skor bobot hanya tampil di sisi Guru BK / Peneliti.</p>
    </div>
    <div class="row">
      <?php if ($N > 0): ?>
        <a href="<?= e(base_url('bk/evaluations.php?export=csv')) ?>" class="btn btn-primary btn-sm">Unduh CSV (Excel)</a>
      <?php endif; ?>
      <button type="button" class="btn btn-sm" data-print><?= icon_svg('printer', 16) ?><span>Cetak Rekap</span></button>
    </div>
  </div>

  <div class="grid-3">
    <div class="card stat-card">
      <div class="stat-label">Jumlah responden (N)</div>
      <div class="stat-value"><?= $N ?></div>
      <div class="small muted">Skor maksimal (SM): <?= $skorMaksSemua ?></div>
    </div>
    <div class="card stat-card">
      <div class="stat-label">Persentase keseluruhan</div>
      <div class="stat-value"><?= $N > 0 ? e((string)$persenKeseluruhan) . '%' : '-' ?></div>
      <div class="small muted tabular">Total skor diperoleh: <?= $totalSkorSemua ?></div>
    </div>
    <div class="card stat-card">
      <div class="stat-label">Kategori interpretasi</div>
      <div class="stat-value <?= $N > 0 ? 'text-ok' : '' ?>"><?= e($kategoriKeseluruhan) ?></div>
      <div class="small muted">Skala 5 kategori Proposal BAB IV</div>
    </div>
  </div>

  <?php if ($N > 0): ?>
    <div class="card stack">
      <h2>Rekap Persentase per Aspek (6 Aspek)</h2>
      <div class="stack" style="gap:10px">
        <?php foreach ($evalData['aspek'] as $gi => $aspek):
          $sumGrup = $skorPerItem[$gi * 3] + $skorPerItem[$gi * 3 + 1] + $skorPerItem[$gi * 3 + 2];
          $pctGrup = round(($sumGrup / ($N * 3 * 4)) * 100, 2);
        ?>
          <div class="bar-row" style="grid-template-columns:220px 1fr 70px">
            <div class="small"><strong><?= e($aspek['judul']) ?></strong></div>
            <div class="progress-track">
              <div class="progress-fill" style="width:<?= (int)round($pctGrup) ?>%"></div>
            </div>
            <div class="tabular small" style="text-align:right;font-weight:600"><?= e((string)$pctGrup) ?>%</div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="card table-wrap">
      <h2 style="margin-bottom:12px">Rincian Persentase per Pernyataan (18 Butir)</h2>
      <table class="table">
        <thead>
          <tr>
            <th style="width:48px">No.</th>
            <th>Pernyataan</th>
            <th>Skor</th>
            <th>Persentase</th>
            <th>Kategori</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $idx = 0;
          foreach ($evalData['aspek'] as $aspek):
            foreach ($aspek['pernyataan'] as $teks):
              $s = $skorPerItem[$idx];
              $pItem = round(($s / ($N * 4)) * 100, 2);
              $idx++;
          ?>
            <tr>
              <td class="tabular"><?= $idx ?></td>
              <td><?= e($teks) ?></td>
              <td class="tabular"><?= $s ?> / <?= $N * 4 ?></td>
              <td class="tabular"><strong><?= e((string)$pItem) ?>%</strong></td>
              <td class="small"><?= e(kategori_evaluasi($pItem)) ?></td>
            </tr>
          <?php endforeach; endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="card stack">
      <h2>Jawaban Pertanyaan Terbuka Siswa</h2>
      <?php foreach ($rows as $r):
        $op = json_decode_arr($r['jawaban_terbuka_json']);
      ?>
        <div style="border-top:1px solid var(--border);padding-top:10px" class="small">
          <strong><?= e($r['nama_lengkap']) ?></strong> <span class="muted">(<?= e($r['jenjang_kelas'] ?? '-') ?>, skor <?= (int)$r['total_skor'] ?>/72 - <?= e((string)$r['persentase']) ?>%)</span>
          <ol style="margin-top:6px">
            <?php foreach ($evalData['pertanyaan_terbuka'] as $j => $q): ?>
              <li><strong><?= e($q) ?></strong><br><?= e($op[$j] ?: '-') ?></li>
            <?php endforeach; ?>
          </ol>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="card">
      <p class="small muted">Belum ada siswa yang mengirimkan Angket Evaluasi NEXTU.</p>
    </div>
  <?php endif; ?>

  <!-- Pengaturan fleksibel Catatan General Dosen No. 8 -->
  <form method="post" class="card stack no-print">
    <?= csrf_field() ?>
    <input type="hidden" name="aksi" value="simpan_mode_evaluasi">
    <h2>Pengaturan Lokasi Angket Evaluasi (Catatan Dosen No. 8)</h2>
    <p class="small muted">
      Anda dapat mempertahankan Angket Evaluasi 18 butir di dalam aplikasi (dengan rekap otomatis di atas), atau mengarahkannya ke Google Form eksternal.
    </p>
    <div class="grid-2">
      <div class="field">
        <label for="mode-eval">Metode pengisian evaluasi</label>
        <select class="input" id="mode-eval" name="mode_evaluasi">
          <option value="internal"<?= $modeEvaluasi === 'internal' ? ' selected' : '' ?>>Di dalam aplikasi NEXTU (Rekap otomatis)</option>
          <option value="gform"<?= $modeEvaluasi === 'gform' ? ' selected' : '' ?>>Arahkan ke Google Form eksternal</option>
        </select>
      </div>
      <div class="field">
        <label for="url-gform">Tautan Google Form (jika memilih Google Form)</label>
        <input class="input" id="url-gform" name="tautan_gform_evaluasi" type="url" placeholder="https://forms.gle/..." value="<?= e($tautanGform) ?>">
      </div>
    </div>
    <div>
      <button type="submit" class="btn btn-sm">Simpan Pengaturan Evaluasi</button>
    </div>
  </form>
</div>

<?php render_footer('bk_evaluations'); ?>
