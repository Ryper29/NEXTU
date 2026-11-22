<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/scoring.php';
require_once __DIR__ . '/../data/theories_materials.php';
require_once __DIR__ . '/../data/holland_items.php';

$user = require_siswa();
$idPengguna = (int)$user['id_pengguna'];

$stmt = db()->prepare('SELECT * FROM hasil_tes_holland WHERE id_pengguna = ?');
$stmt->execute([$idPengguna]);
$tes = $stmt->fetch() ?: null;

if (!$tes) {
    set_flash('info', 'Kamu belum mengerjakan Tes Minat Holland. Yuk baca materi pengantar dulu lalu mulai tes.');
    redirect('pages/holland_intro.php');
}

$instrumen = data_holland();
$riasec = data_riasec();
$jawaban = json_decode_arr($tes['jawaban_json']);
$hitung = hitung_skor_holland($jawaban, $instrumen);
$top3 = array_slice($hitung['urutan'], 0, 3);
$labelRank = ['Kecenderungan Paling Kuat', 'Kecenderungan Kuat', 'Kecenderungan Pendukung'];

render_header('Hasil Tes Minat Holland', 'holland');
?>

<div class="stack stack-lg">
  <div class="page-header" style="margin-bottom:0">
    <div>
      <h1>Hasil Tes Minat Karier Holland (RIASEC)</h1>
      <p class="page-subtitle">Diperbarui <?= e(format_tanggal_id($tes['diperbarui_pada'] ?? $tes['selesai_pada'], true)) ?></p>
    </div>
    <div class="row">
      <a href="<?= e(base_url('pages/holland_test.php')) ?>" class="btn btn-sm">Ulangi Tes</a>
      <a href="<?= e(base_url('pages/report.php')) ?>" class="btn btn-primary btn-sm">Buka Rapor Terpadu</a>
    </div>
  </div>

  <div class="card card-accent">
    <div class="nexi-box">
      <?= nexi_svg('happy', 76) ?>
      <div>
        <div class="small muted">Kode 3 Huruf Minatmu</div>
        <div class="riasec-code"><?= e($tes['kode_minat']) ?></div>
        <p class="small">
          Tiga tipe minat yang paling menonjol dari jawabanmu:
          <strong>
            <?= e(implode(', ', array_map(fn($k) => $riasec[$k]['nama'] . ' (' . $riasec[$k]['indonesia'] . ')', $top3))) ?>
          </strong>.
        </p>
      </div>
    </div>
  </div>

  <div class="grid-3">
    <?php foreach ($top3 as $idx => $kode):
      $info = $riasec[$kode];
    ?>
      <div class="card" style="border-left:3px solid <?= e($info['warna']) ?>">
        <div class="small muted"><?= e($labelRank[$idx]) ?></div>
        <h3><?= e($info['kode']) ?> - <?= e($info['nama']) ?> (<?= e($info['indonesia']) ?>)</h3>
        <p class="small"><?= e($info['ringkas']) ?></p>
        <p class="small muted" style="margin-top:8px"><strong>Contoh bidang:</strong> <?= e($info['bidang']) ?></p>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="card stack">
    <h2>Profil Lengkap 6 Tipe RIASEC</h2>
    <div class="stack" style="gap:10px">
      <?php foreach ($hitung['urutan'] as $kode):
        $info = $riasec[$kode];
        $persen = (float)$hitung['persen'][$kode];
      ?>
        <div class="bar-row">
          <div>
            <strong><?= e($kode) ?></strong> - <?= e($info['indonesia']) ?>
          </div>
          <div class="progress-track">
            <div class="progress-fill" style="width:<?= max(4, (int)round($persen)) ?>%;background:<?= e($info['warna']) ?>"></div>
          </div>
          <div class="tabular" style="text-align:right;font-weight:600"><?= e((string)$persen) ?>%</div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <?php if ($tes['refleksi_keunggulan'] || $tes['refleksi_pencapaian'] || $tes['refleksi_pengembangan']): ?>
    <div class="card stack">
      <h2>Catatan Refleksi Kemampuan Dirimu</h2>
      <?php if ($tes['refleksi_keunggulan']): ?>
        <div>
          <div class="small muted">Keunggulan diri</div>
          <p><?= nl2br(e($tes['refleksi_keunggulan'])) ?></p>
        </div>
      <?php endif; ?>
      <?php if ($tes['refleksi_pencapaian']): ?>
        <div>
          <div class="small muted">Pencapaian yang membanggakan</div>
          <p><?= nl2br(e($tes['refleksi_pencapaian'])) ?></p>
        </div>
      <?php endif; ?>
      <?php if ($tes['refleksi_pengembangan']): ?>
        <div>
          <div class="small muted">Hal yang ingin dikembangkan</div>
          <p><?= nl2br(e($tes['refleksi_pengembangan'])) ?></p>
        </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <div class="card card-warn">
    <h3>Catatan Penting (Bukan Diagnosis Mutlak)</h3>
    <p class="small">
      Hasil Tes Holland (RIASEC) ini bersifat informatif untuk membuka wawasan eksplorasi profesi dan jurusan, bukan diagnosis psikologis dan bukan penentu mutlak masa depanmu.
      Diskusikan hasilnya dengan Guru BK dan orang tua sambil mengeksplorasi informasi dunia kerja secara lebih luas.
    </p>
  </div>

  <div class="row">
    <a href="<?= e(base_url('pages/explore.php')) ?>" class="btn btn-primary">Lanjut ke Eksplorasi 24 Profesi</a>
    <a href="<?= e(base_url('pages/majors.php')) ?>" class="btn">Lihat Rekomendasi Jurusan</a>
    <a href="<?= e(base_url('pages/report.php')) ?>" class="btn">Lihat Rapor Terpadu</a>
  </div>
</div>

<?php render_footer('holland'); ?>
