<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../data/theories_materials.php';

$user = require_login();
$materiList = data_materi();
$teoriList = data_teori();
$riasecList = data_riasec();
$nilaiIslam = data_nilai_keislaman();
$referensi = data_referensi_lengkap();

$aktif = $_GET['topik'] ?? 'kenali_dirimu';
$validIds = array_merge(array_column($materiList, 'id'), ['teori_ilmiah', 'nilai_keislaman', 'daftar_pustaka']);
if (!in_array($aktif, $validIds, true)) {
    $aktif = 'kenali_dirimu';
}

render_header('Ruang Materi & Landasan Teori', 'materials');
?>

<div class="stack stack-lg">
  <div class="page-header" style="margin-bottom:0">
    <div>
      <h1>Ruang Materi Bimbingan Karier</h1>
      <p class="page-subtitle">Lima materi inti dari Modul NEXTU, landasan teori ilmiah, integrasi nilai keislaman BKPI, dan daftar pustaka resmi.</p>
    </div>
    <?php if (is_siswa()): ?>
      <a href="<?= e(base_url('pages/holland_intro.php')) ?>" class="btn btn-primary btn-sm">Ke Tes Minat & Bakat</a>
    <?php endif; ?>
  </div>

  <div class="master-detail">
    <div class="card materi-sidebar" style="padding:12px">
      <div class="small muted" style="font-weight:600;padding:4px 8px 8px">Pilih Topik Bacaan</div>
      <div class="materi-list">
        <?php foreach ($materiList as $m): ?>
          <button type="button" class="materi-item<?= $aktif === $m['id'] ? ' active' : '' ?>" data-materi-trigger="<?= e($m['id']) ?>">
            <span class="small muted">Materi <?= (int)$m['urutan'] ?> - <?= e($m['durasi']) ?></span>
            <strong style="font-size:0.95rem;color:var(--text)"><?= e($m['judul']) ?></strong>
          </button>
        <?php endforeach; ?>
        <hr class="divider" style="margin:6px 0">
        <button type="button" class="materi-item<?= $aktif === 'teori_ilmiah' ? ' active' : '' ?>" data-materi-trigger="teori_ilmiah">
          <span class="small muted">Landasan Ilmiah</span>
          <strong style="font-size:0.95rem;color:var(--text)">Teori Super, Holland & SCCT</strong>
        </button>
        <button type="button" class="materi-item<?= $aktif === 'nilai_keislaman' ? ' active' : '' ?>" data-materi-trigger="nilai_keislaman">
          <span class="small muted">Integrasi BKPI</span>
          <strong style="font-size:0.95rem;color:var(--text)">Nilai Keislaman dalam Karier</strong>
        </button>
        <button type="button" class="materi-item<?= $aktif === 'daftar_pustaka' ? ' active' : '' ?>" data-materi-trigger="daftar_pustaka">
          <span class="small muted">Rujukan Akademik</span>
          <strong style="font-size:0.95rem;color:var(--text)">Daftar Pustaka Lengkap</strong>
        </button>
      </div>
    </div>

    <div class="stack">
      <?php foreach ($materiList as $m): ?>
        <article class="card stack" data-materi-panel="<?= e($m['id']) ?>"<?= $aktif !== $m['id'] ? ' hidden' : '' ?>>
          <div>
            <div class="small text-accent">Materi <?= (int)$m['urutan'] ?> - <?= e($m['subjudul']) ?></div>
            <h2><?= e($m['judul']) ?></h2>
          </div>

          <?php foreach ($m['isi'] as $paragraf): ?>
            <p><?= e($paragraf) ?></p>
          <?php endforeach; ?>

          <div class="card card-accent" style="background:var(--surface-subtle);box-shadow:none">
            <p class="small" style="margin:0"><?= e($m['contoh']) ?></p>
          </div>

          <?php if ($m['id'] === 'kenali_dirimu'): ?>
            <div>
              <h3>Ringkasan 6 Tipe Minat RIASEC (John L. Holland)</h3>
              <div class="grid-2" style="margin-top:8px">
                <?php foreach ($riasecList as $r): ?>
                  <div class="card" style="padding:14px;border-left:3px solid <?= e($r['warna']) ?>;box-shadow:none">
                    <h4><?= e($r['kode']) ?> - <?= e($r['nama']) ?> (<?= e($r['indonesia']) ?>)</h4>
                    <p class="small"><?= e($r['ringkas']) ?></p>
                    <p class="small muted" style="margin-top:6px"><strong>Contoh bidang:</strong> <?= e($r['bidang']) ?></p>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>

          <div class="ref-box">
            <strong>Sumber Referensi:</strong> <?= e($m['referensi']) ?>
          </div>

          <?php if (is_siswa()): ?>
            <div>
              <a href="<?= e(base_url($m['fitur_url'])) ?>" class="btn btn-primary"><?= e($m['fitur_lbl']) ?></a>
            </div>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>

      <article class="card stack" data-materi-panel="teori_ilmiah"<?= $aktif !== 'teori_ilmiah' ? ' hidden' : '' ?>>
        <div>
          <div class="small text-accent">Kajian Pustaka & Dasar Konseptual</div>
          <h2>Landasan Teori Bimbingan Karier NEXTU</h2>
        </div>
        <?php foreach ($teoriList as $t): ?>
          <div class="card" style="box-shadow:none;background:var(--surface-subtle)">
            <h3><?= e($t['judul']) ?></h3>
            <p class="small"><?= e($t['ringkas']) ?></p>
            <ul class="small">
              <?php foreach ($t['poin'] as $poin): ?>
                <li><?= e($poin) ?></li>
              <?php endforeach; ?>
            </ul>
            <div class="small muted" style="margin-top:8px">
              <strong>Referensi:</strong> <?= e(implode(' | ', $t['referensi'])) ?>
            </div>
          </div>
        <?php endforeach; ?>
      </article>

      <article class="card stack" data-materi-panel="nilai_keislaman"<?= $aktif !== 'nilai_keislaman' ? ' hidden' : '' ?>>
        <div>
          <div class="small text-accent">Integrasi Nilai BKPI (Modul Bab II.B)</div>
          <h2>Nilai Keislaman dalam Merencanakan Karier</h2>
          <p>Nilai keislaman digunakan untuk menguatkan proses refleksi, kejujuran, dan tanggung jawab siswa, bukan untuk menghakimi cita-cita atau kemampuan siswa.</p>
        </div>
        <div class="stack">
          <?php foreach ($nilaiIslam as $n): ?>
            <div class="card card-ok" style="box-shadow:none">
              <h3 style="margin-bottom:4px"><?= e($n['nilai']) ?></h3>
              <p class="small"><?= e($n['penjelasan']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </article>

      <article class="card stack" data-materi-panel="daftar_pustaka"<?= $aktif !== 'daftar_pustaka' ? ' hidden' : '' ?>>
        <div>
          <div class="small text-accent">Rujukan Ilmiah Resmi</div>
          <h2>Daftar Pustaka NEXTU</h2>
          <p class="small muted">Seluruh teori, materi, instrumen skrining, dan pedoman etika pada aplikasi NEXTU mengacu pada referensi berikut:</p>
        </div>
        <ol class="small">
          <?php foreach ($referensi as $r): ?>
            <li><?= e($r) ?></li>
          <?php endforeach; ?>
        </ol>
      </article>
    </div>
  </div>
</div>

<?php render_footer('materials'); ?>
