<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/scoring.php';
require_once __DIR__ . '/../data/screening_items.php';

$user = require_siswa();
$rapor = ambil_rapor_siswa((int)$user['id_pengguna']);
$skriningMeta = data_skrining();

$prioritas = json_decode_arr($rapor['skrining']['area_prioritas_json'] ?? null);
$kodeMinat = $rapor['holland']['kode_minat'] ?? null;
$profesiDilihat = count(json_decode_arr($rapor['eksplorasi']['profesi_dilihat_json'] ?? null));
$jurusanCount = count($rapor['jurusan']);
$konsulTerbaru = $rapor['konsultasi'][0] ?? null;

$milestones = [
    ['lbl' => 'Skrining Awal',       'done' => $rapor['tahap']['skrining'],   'c' => 'yellow'],
    ['lbl' => 'Tes Minat Holland',   'done' => $rapor['tahap']['holland'],    'c' => 'green'],
    ['lbl' => 'Eksplorasi Karier',   'done' => $rapor['tahap']['eksplorasi'], 'c' => 'blue'],
    ['lbl' => 'Rekomendasi Jurusan', 'done' => $rapor['tahap']['jurusan'],    'c' => 'purple'],
    ['lbl' => 'Perencanaan Karier',  'done' => $rapor['tahap']['rencana'],    'c' => 'orange'],
    ['lbl' => 'Konsultasi Guru BK',  'done' => $rapor['tahap']['konsultasi'], 'c' => 'pink'],
];

render_header('Beranda Siswa', 'home');
?>

<div class="stack stack-lg">
  <div class="hero-nextu">
    <?= nexi_svg('cheer', 94) ?>
    <div style="min-width:0">
      <h1 style="margin-bottom:4px">Halo, <?= e($user['nama_lengkap']) ?>!</h1>
      <p>Yuk, rencanakan masa depanmu bersama NEXTU!</p>
      <div class="small" style="opacity:0.9;margin-top:4px;font-weight:700">
        <?= e($user['jenjang_kelas'] ?? 'Siswa') ?><?= !empty($user['asal_sekolah']) ? ' - ' . e($user['asal_sekolah']) : '' ?>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="row between">
      <h3 style="margin:0">Perjalananmu</h3>
      <strong class="tabular"><?= $rapor['selesai_count'] ?> dari <?= $rapor['total_tahap'] ?> selesai</strong>
    </div>
    <div class="mdots" aria-label="Progres 6 tahap perjalanan karier">
      <?php foreach ($milestones as $i => $ms): ?>
        <?php if ($i > 0): ?><i class="mline"></i><?php endif; ?>
        <span class="mdot c-<?= e($ms['c']) ?><?= $ms['done'] ? ' done' : '' ?>" title="<?= e($ms['lbl']) ?>">
          <?= $ms['done'] ? icon_svg('check', 16) : '' ?>
        </span>
      <?php endforeach; ?>
    </div>
    <p class="small muted">
      <?php if (!$rapor['tahap']['skrining']): ?>
        Mulai dari Kuesioner Skrining Awal agar NEXTU bisa menyarankan fitur yang paling sesuai kebutuhanmu.
      <?php elseif (!$rapor['tahap']['holland']): ?>
        Skrining selesai! Lanjut baca Materi Pengantar dan kerjakan Tes Minat Holland (RIASEC).
      <?php elseif ($rapor['selesai_count'] < $rapor['total_tahap']): ?>
        Bagus, terus jelajahi profesi, jurusan, rencana karier, dan diskusi dengan Guru BK ya.
      <?php else: ?>
        Keren! Seluruh tahap utama selesai. Kamu bisa mencetak Rapor Karier Terpadu kapan saja.
      <?php endif; ?>
    </p>
  </div>

  <?php if (!empty($prioritas)): ?>
    <div class="card card-accent stack">
      <div class="nexi-box">
        <?= nexi_svg('happy', 58) ?>
        <div style="flex:1;min-width:0">
          <div class="row between" style="gap:6px">
            <h3 style="margin:0">Fokus yang disarankan dari Skrining Awalmu</h3>
            <a href="<?= e(base_url('pages/screening.php')) ?>" class="small">Lihat rincian</a>
          </div>
          <p class="small muted">Pilih salah satu layanan berikut untuk mulai melangkah:</p>
        </div>
      </div>
      <div class="priority-list">
        <?php foreach ($prioritas as $kodeArea):
          $m = $skriningMeta['area'][$kodeArea] ?? null;
          if (!$m) continue;
        ?>
          <a href="<?= e(base_url($m['url'])) ?>" class="btn btn-sm">
            <span><?= e($m['fitur']) ?></span>
            <?= icon_svg('arrow', 17) ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  <?php else: ?>
    <div class="card card-warn row between">
      <div>
        <h3 style="margin-bottom:2px">Skrining Awal Belum Diisi</h3>
        <p class="small">Isi 8 pernyataan singkat untuk memetakan kebutuhan kariermu lebih dulu.</p>
      </div>
      <a href="<?= e(base_url('pages/screening.php')) ?>" class="btn btn-primary btn-sm">Mulai Skrining</a>
    </div>
  <?php endif; ?>

  <div>
    <h2 style="margin-bottom:12px">Pilih Fitur NEXTU</h2>
    <div class="feature-grid">
      <a href="<?= e(base_url('pages/holland_intro.php')) ?>" class="feature-card c-green">
        <span class="feature-badge"><?= icon_svg('clipboard', 26) ?></span>
        <div class="feature-card-body">
          <h3>Tes Minat & Bakat</h3>
          <p><?= $kodeMinat ? 'Kode minatmu: ' . e($kodeMinat) . ' (buka materi atau tes)' : 'Baca materi pengantar lalu mulai Tes Holland' ?></p>
        </div>
        <span class="feature-card-arrow"><?= icon_svg('arrow', 20) ?></span>
      </a>

      <a href="<?= e(base_url('pages/explore.php')) ?>" class="feature-card c-blue">
        <span class="feature-badge"><?= icon_svg('briefcase', 26) ?></span>
        <div class="feature-card-body">
          <h3>Eksplorasi Karier</h3>
          <p><?= $profesiDilihat ? e((string)$profesiDilihat) . ' dari 24 profesi sudah dilihat' : 'Kenali 24 profesi & prospek kerjanya' ?></p>
        </div>
        <span class="feature-card-arrow"><?= icon_svg('arrow', 20) ?></span>
      </a>

      <a href="<?= e(base_url('pages/majors.php')) ?>" class="feature-card c-purple">
        <span class="feature-badge"><?= icon_svg('cap', 26) ?></span>
        <div class="feature-card-body">
          <h3>Rekomendasi Jurusan</h3>
          <p><?= $jurusanCount ? e((string)$jurusanCount) . ' jurusan disimpan di pertimbangan' : 'Jelajahi 16 jurusan sesuai minatmu' ?></p>
        </div>
        <span class="feature-card-arrow"><?= icon_svg('arrow', 20) ?></span>
      </a>

      <a href="<?= e(base_url('pages/plan.php')) ?>" class="feature-card c-orange">
        <span class="feature-badge"><?= icon_svg('calendar', 26) ?></span>
        <div class="feature-card-body">
          <h3>Perencanaan Karier</h3>
          <p><?= $rapor['tahap']['rencana'] ? 'Rencana karier tersimpan (ketuk untuk tinjau)' : 'Susun langkah konkret & nilai keislaman' ?></p>
        </div>
        <span class="feature-card-arrow"><?= icon_svg('arrow', 20) ?></span>
      </a>

      <a href="<?= e(base_url('pages/consultation.php')) ?>" class="feature-card c-pink">
        <span class="feature-badge"><?= icon_svg('chat', 26) ?></span>
        <div class="feature-card-body">
          <h3>Konsultasi dengan Guru BK</h3>
          <p><?= $konsulTerbaru ? 'Status terbaru: ' . e(ucfirst($konsulTerbaru['status_konsultasi'])) : 'Pilih topik spesifik, ajukan jadwal, & baca balasan' ?></p>
        </div>
        <span class="feature-card-arrow"><?= icon_svg('arrow', 20) ?></span>
      </a>

      <a href="<?= e(base_url('pages/report.php')) ?>" class="feature-card c-yellow">
        <span class="feature-badge"><?= icon_svg('file', 26) ?></span>
        <div class="feature-card-body">
          <h3>Rapor Karier Terpadu</h3>
          <p>Ringkasan seluruh fitur dalam satu halaman siap cetak PDF.</p>
        </div>
        <span class="feature-card-arrow"><?= icon_svg('arrow', 20) ?></span>
      </a>
    </div>
  </div>

  <?php if ($konsulTerbaru && !empty($konsulTerbaru['balasan_guru_bk'])): ?>
    <div class="card card-ok">
      <h3>Balasan Terbaru dari Guru BK</h3>
      <p class="small" style="margin-top:4px"><?= nl2br(e($konsulTerbaru['balasan_guru_bk'])) ?></p>
      <div class="small" style="margin-top:6px;opacity:0.9">
        Penanggap: <?= e($konsulTerbaru['nama_guru_bk'] ?? 'Guru BK') ?> - Status: <strong><?= e(ucfirst($konsulTerbaru['status_konsultasi'])) ?></strong>
      </div>
    </div>
  <?php endif; ?>

  <p class="small muted" style="text-align:center;font-weight:700">
    Langkah kecil hari ini, untuk masa depan yang besar nanti.
  </p>
</div>

<?php render_footer('home'); ?>
