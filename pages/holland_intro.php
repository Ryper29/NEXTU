<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../data/theories_materials.php';
require_once __DIR__ . '/../data/holland_items.php';

$user = require_siswa();
$idPengguna = (int)$user['id_pengguna'];

$stmt = db()->prepare('SELECT kode_minat, selesai_pada FROM hasil_tes_holland WHERE id_pengguna = ?');
$stmt->execute([$idPengguna]);
$sudahTes = $stmt->fetch() ?: null;

$riasec = data_riasec();
$instrumen = data_holland();
$materi1 = data_materi()[0];

render_header('Materi Pengantar & Tes Minat Bakat', 'holland');
?>

<div class="stack stack-lg">
  <div class="page-header" style="margin-bottom:0">
    <div>
      <h1>Materi Pengantar: Kenali Dirimu & Teori RIASEC</h1>
      <p class="page-subtitle">Bacalah ringkasan materi berikut terlebih dahulu agar kamu memahami makna Tes Minat Karier Holland (RIASEC) sebelum mulai mengerjakan.</p>
    </div>
    <?php if ($sudahTes): ?>
      <a href="<?= e(base_url('pages/holland_result.php')) ?>" class="btn btn-primary btn-sm">Lihat Hasil Tes (<?= e($sudahTes['kode_minat']) ?>)</a>
    <?php endif; ?>
  </div>

  <div class="card card-accent stack">
    <div class="nexi-box">
      <?= nexi_svg('happy', 64) ?>
      <div>
        <h2>Mengapa Perlu Mengenali Minat & Bakat?</h2>
        <p class="small">
          Sebelum memilih SMA/SMK/MA, mata pelajaran pilihan, atau jurusan kuliah, memahami kegiatan yang kamu nikmati dan kekuatan dirimu akan membantu mengambil keputusan secara sadar, bukan sekadar ikut teman.
        </p>
      </div>
    </div>

    <?php foreach ($materi1['isi'] as $paragraf): ?>
      <p><?= e($paragraf) ?></p>
    <?php endforeach; ?>

    <div class="card" style="background:var(--surface-subtle);box-shadow:none">
      <p class="small" style="margin:0"><?= e($materi1['contoh']) ?></p>
    </div>
  </div>

  <div class="stack">
    <div>
      <h2>Mengenal 6 Tipe Minat Karier Holland (RIASEC)</h2>
      <p class="small muted">Menurut John L. Holland (1997), setiap orang biasanya memiliki kombinasi beberapa tipe minat. Tiga tipe tertinggi membentuk kode minat 3 huruf yang digunakan untuk membuka eksplorasi.</p>
    </div>
    <div class="grid-2">
      <?php foreach ($riasec as $r): ?>
        <div class="card" style="border-left:3px solid <?= e($r['warna']) ?>">
          <h3><?= e($r['kode']) ?> - <?= e($r['nama']) ?> (<?= e($r['indonesia']) ?>)</h3>
          <p class="small"><?= e($r['ringkas']) ?></p>
          <ul class="small" style="margin-top:6px">
            <?php foreach ($r['ciri'] as $ciri): ?>
              <li><?= e($ciri) ?></li>
            <?php endforeach; ?>
          </ul>
          <p class="small muted" style="margin-top:8px"><strong>Contoh bidang:</strong> <?= e($r['bidang']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="card card-warn stack">
    <h3>Petunjuk & Catatan Etis Sebelum Mengerjakan Tes</h3>
    <ul class="small">
      <li>Tes ini memuat <strong><?= count($instrumen['butir']) ?> pernyataan aktivitas</strong>. Pilih seberapa sesuai pernyataan tersebut dengan dirimu: <strong>Sangat Sesuai (SS)</strong>, <strong>Sesuai (S)</strong>, <strong>Kurang Sesuai (KS)</strong>, atau <strong>Tidak Sesuai (TS)</strong>.</li>
      <li>Tidak ada jawaban benar atau salah. Jawablah jujur sesuai ketertarikanmu, bukan karena tekanan orang lain.</li>
      <li>Setelah mengisi pernyataan, kamu akan melengkapi <strong>Lembar Refleksi Kemampuan Diri</strong> (3 pertanyaan singkat).</li>
      <li><strong>Penting:</strong> Hasil tes ini bukan diagnosis psikologis dan bukan penetapan bakat secara mutlak. Minat dan kemampuan dapat terus berkembang.</li>
    </ul>

    <div class="row" style="margin-top:6px">
      <a href="<?= e(base_url('pages/holland_test.php')) ?>" class="btn btn-primary">
        <?= $sudahTes ? 'Kerjakan Ulang Tes Minat Holland' : 'Saya Paham, Mulai Tes Minat Holland' ?>
      </a>
      <?php if ($sudahTes): ?>
        <a href="<?= e(base_url('pages/holland_result.php')) ?>" class="btn">Lihat Hasil Sebelumnya</a>
      <?php endif; ?>
      <a href="<?= e(base_url('pages/materials.php?topik=teori_ilmiah')) ?>" class="btn btn-ghost">Baca Teori Lengkap</a>
    </div>
  </div>

  <details class="ref-box">
    <summary>Sumber Referensi Materi & Instrumen Tes Holland</summary>
    <ul>
      <?php foreach ($instrumen['referensi'] as $ref): ?>
        <li><?= e($ref) ?></li>
      <?php endforeach; ?>
      <li>Super, D. E. (1980, 1990). A life-span, life-space approach to career development.</li>
      <li>Lent, R. W., Brown, S. D., & Hackett, G. (1994). Social Cognitive Career Theory. Journal of Vocational Behavior, 45(1), 79-122.</li>
    </ul>
  </details>
</div>

<?php render_footer('holland'); ?>
