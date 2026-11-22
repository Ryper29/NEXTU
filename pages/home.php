<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/scoring.php';
require_once __DIR__ . '/../data/screening_items.php';

$user = require_siswa();
$rapor = ambil_rapor_siswa((int)$user['id_pengguna']);
$skriningMeta = data_skrining();

$persenProgres = (int)round(($rapor['selesai_count'] / max(1, $rapor['total_tahap'])) * 100);
$prioritas = json_decode_arr($rapor['skrining']['area_prioritas_json'] ?? null);
$kodeMinat = $rapor['holland']['kode_minat'] ?? null;
$profesiDilihat = count(json_decode_arr($rapor['eksplorasi']['profesi_dilihat_json'] ?? null));
$jurusanCount = count($rapor['jurusan']);
$konsulTerbaru = $rapor['konsultasi'][0] ?? null;

render_header('Beranda Siswa', 'home');
?>

<div class="stack stack-lg">
  <div class="card">
    <div class="nexi-box">
      <?= nexi_svg('happy', 68) ?>
      <div style="flex:1;min-width:0">
        <h1 style="margin-bottom:2px">Halo, <?= e($user['nama_lengkap']) ?>!</h1>
        <p class="small muted" style="margin-bottom:8px">
          <?= e($user['jenjang_kelas'] ?? 'Siswa') ?><?= !empty($user['asal_sekolah']) ? ' - ' . e($user['asal_sekolah']) : '' ?>
        </p>
        <p class="small">
          <?php if (!$rapor['tahap']['skrining']): ?>
            Mulai dari Kuesioner Skrining Awal agar kita tahu bagian karier mana yang paling kamu butuhkan saat ini.
          <?php elseif (!$rapor['tahap']['holland']): ?>
            Skrining awal sudah selesai! Yuk baca Materi Pengantar dan lanjutkan ke Tes Minat Holland (RIASEC).
          <?php elseif ($rapor['selesai_count'] < $rapor['total_tahap']): ?>
            Perjalanan kariermu terus berjalan baik. Lanjutkan eksplorasi profesi, jurusan, rencana, dan konsultasi Guru BK.
          <?php else: ?>
            Luar biasa! Seluruh tahap utama sudah kamu selesaikan. Kamu bisa meninjau dan mencetak Rapor Karier Terpadu kapan saja.
          <?php endif; ?>
        </p>
      </div>
    </div>

    <hr class="divider">

    <div class="row between small" style="margin-bottom:6px">
      <strong>Progres Perjalanan Karier</strong>
      <span class="tabular"><strong><?= $rapor['selesai_count'] ?> dari <?= $rapor['total_tahap'] ?></strong> tahap utama (<?= $persenProgres ?>%)</span>
    </div>
    <div class="progress-track" role="progressbar" aria-valuenow="<?= $persenProgres ?>" aria-valuemin="0" aria-valuemax="100">
      <div class="progress-fill" style="width:<?= $persenProgres ?>%"></div>
    </div>
  </div>

  <?php if (!empty($prioritas)): ?>
    <div class="card card-accent">
      <div class="row between" style="margin-bottom:6px">
        <h2 style="margin:0">Fokus Disarankan dari Skrining Awal</h2>
        <a href="<?= e(base_url('pages/screening.php')) ?>" class="small">Lihat rincian</a>
      </div>
      <div class="row" style="margin-top:8px">
        <?php foreach ($prioritas as $kodeArea):
          $m = $skriningMeta['area'][$kodeArea] ?? null;
          if (!$m) continue;
        ?>
          <a href="<?= e(base_url($m['url'])) ?>" class="btn btn-sm"><?= e($m['fitur']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  <?php else: ?>
    <div class="card card-warn row between">
      <div>
        <h3 style="margin-bottom:2px">Skrining Awal Belum Diisi</h3>
        <p class="small">Isi 8 pernyataan singkat untuk memetakan kebutuhan kariermu terlebih dahulu.</p>
      </div>
      <a href="<?= e(base_url('pages/screening.php')) ?>" class="btn btn-primary btn-sm">Mulai Skrining</a>
    </div>
  <?php endif; ?>

  <div>
    <h2 style="margin-bottom:12px">Layanan Utama NEXTU</h2>
    <div class="grid-2">
      <div class="card catalog-card">
        <div>
          <div class="row between">
            <h3>Materi & Tes Minat Holland</h3>
            <span class="small <?= $kodeMinat ? 'text-ok' : 'muted' ?>"><?= $kodeMinat ? 'Kode ' . e($kodeMinat) : 'Belum tes' ?></span>
          </div>
          <p class="small">Pelajari materi pengantar BK karier dan 6 tipe RIASEC, lalu kerjakan Tes Minat Holland serta refleksi kemampuan diri.</p>
        </div>
        <div class="row">
          <a href="<?= e(base_url('pages/holland_intro.php')) ?>" class="btn btn-primary btn-sm"><?= $kodeMinat ? 'Buka Materi & Tes' : 'Mulai dari Materi' ?></a>
          <?php if ($kodeMinat): ?>
            <a href="<?= e(base_url('pages/holland_result.php')) ?>" class="btn btn-sm">Lihat Hasil</a>
          <?php endif; ?>
        </div>
      </div>

      <div class="card catalog-card">
        <div>
          <div class="row between">
            <h3>Eksplorasi Karier</h3>
            <span class="small <?= $profesiDilihat >= 2 ? 'text-ok' : 'muted' ?> tabular"><?= $profesiDilihat ?> profesi dilihat</span>
          </div>
          <p class="small">Jelajahi 24 profesi lintas bidang lengkap dengan tugas, keterampilan, jalur studi, dan prospek kerja, lalu bandingkan 2 pilihan.</p>
        </div>
        <div class="row">
          <a href="<?= e(base_url('pages/explore.php')) ?>" class="btn btn-primary btn-sm">Jelajahi 24 Profesi</a>
          <a href="<?= e(base_url('pages/compare.php')) ?>" class="btn btn-sm">Bandingkan</a>
        </div>
      </div>

      <div class="card catalog-card">
        <div>
          <div class="row between">
            <h3>Rekomendasi Jurusan</h3>
            <span class="small <?= $jurusanCount > 0 ? 'text-ok' : 'muted' ?> tabular"><?= $jurusanCount ?> disimpan</span>
          </div>
          <p class="small">Tinjau 16 jurusan pendidikan lanjutan (termasuk BKPI) yang diurutkan mengikuti kecenderungan minatmu.</p>
        </div>
        <div>
          <a href="<?= e(base_url('pages/majors.php')) ?>" class="btn btn-primary btn-sm">Lihat Jurusan</a>
        </div>
      </div>

      <div class="card catalog-card">
        <div>
          <div class="row between">
            <h3>Perencanaan Karier</h3>
            <span class="small <?= $rapor['tahap']['rencana'] ? 'text-ok' : 'muted' ?>"><?= $rapor['tahap']['rencana'] ? 'Tersimpan' : 'Belum disusun' ?></span>
          </div>
          <p class="small">Susun fokus belajar, target studi, langkah konkret 7 hari hingga 1 semester, solusi hambatan, dan penguatan nilai keislaman.</p>
        </div>
        <div>
          <a href="<?= e(base_url('pages/plan.php')) ?>" class="btn btn-primary btn-sm"><?= $rapor['tahap']['rencana'] ? 'Perbarui Rencana' : 'Susun Rencana' ?></a>
        </div>
      </div>

      <div class="card catalog-card">
        <div>
          <div class="row between">
            <h3>Konsultasi dengan Guru BK</h3>
            <span class="small <?= $konsulTerbaru ? 'text-ok' : 'muted' ?>">
              <?= $konsulTerbaru ? 'Status: ' . e(ucfirst($konsulTerbaru['status_konsultasi'])) : 'Belum diajukan' ?>
            </span>
          </div>
          <p class="small">Siapkan bahan konsultasi, pilih topik spesifik masalah kariermu, ajukan jadwal, dan baca balasan langsung dari Guru BK.</p>
        </div>
        <div>
          <a href="<?= e(base_url('pages/consultation.php')) ?>" class="btn btn-primary btn-sm">Buka Konsultasi BK</a>
        </div>
      </div>

      <div class="card catalog-card card-accent">
        <div>
          <div class="row between">
            <h3>Rapor Karier Terpadu</h3>
            <span class="small text-accent">Siap cetak PDF</span>
          </div>
          <p class="small">Ringkasan utuh seluruh hasil skrining, tes minat, eksplorasi profesi, jurusan, rencana, refleksi akhir, dan konsultasi dalam satu halaman.</p>
        </div>
        <div class="row">
          <a href="<?= e(base_url('pages/report.php')) ?>" class="btn btn-primary btn-sm">Buka Rapor</a>
          <a href="<?= e(base_url('pages/reflection_eval.php')) ?>" class="btn btn-sm">Refleksi & Evaluasi</a>
        </div>
      </div>
    </div>
  </div>

  <?php if ($konsulTerbaru && !empty($konsulTerbaru['balasan_guru_bk'])): ?>
    <div class="card card-ok">
      <h3>Balasan Terbaru dari Guru BK</h3>
      <p class="small" style="margin-top:4px"><?= nl2br(e($konsulTerbaru['balasan_guru_bk'])) ?></p>
      <div class="small muted" style="margin-top:6px">
        Penanggap: <?= e($konsulTerbaru['nama_guru_bk'] ?? 'Guru BK') ?> - Status: <strong><?= e(ucfirst($konsulTerbaru['status_konsultasi'])) ?></strong>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php render_footer('home'); ?>
