<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../data/theories_materials.php';
require_once __DIR__ . '/../data/screening_items.php';
require_once __DIR__ . '/../data/holland_items.php';
require_once __DIR__ . '/../data/evaluation_items.php';

$skrining = data_skrining();
$holland = data_holland();
$riasec = data_riasec();
$refleksi = data_refleksi_akhir();

render_header('Lembar Kerja Cetak & Panduan Luring', 'worksheets', is_logged_in());
?>

<div class="stack stack-lg">
  <div class="page-header no-print" style="margin-bottom:0">
    <div>
      <h1>Solusi Luring (Offline): Lembar Kerja Siap Cetak</h1>
      <p class="page-subtitle">
        Menjawab keterbatasan sinyal internet di sekolah atau rumah: selain dukungan PWA (cache luring otomatis),
        Guru BK dan siswa dapat mencetak halaman ini (atau simpan sebagai PDF) untuk kegiatan bimbingan karier secara tatap muka tanpa internet.
      </p>
    </div>
    <div class="row">
      <button type="button" class="btn btn-primary" data-print><?= icon_svg('printer', 18) ?><span>Cetak / Simpan PDF</span></button>
      <?php if (!is_logged_in()): ?>
        <a href="<?= e(base_url('index.php')) ?>" class="btn">Kembali</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="card card-accent stack">
    <h2 style="margin:0">NEXTU (Next You, Better Future) - Lembar Kerja Luring Siswa</h2>
    <div class="worksheet-meta small">
      <div class="fill-item"><span>Nama / Inisial:</span><span class="inline-fill"></span></div>
      <div class="fill-item"><span>Kelas:</span><span class="inline-fill"></span></div>
      <div class="fill-item"><span>Tanggal:</span><span class="inline-fill"></span></div>
    </div>
    <p class="small muted">Catatan Privasi: Lembar kerja ini bersifat rahasia dan hanya dibagikan kepada Guru BK sesuai persetujuan siswa (UU PDP No. 27/2022).</p>
  </div>

  <div class="card stack">
    <h3>Bagian A: Kuesioner Skrining Kebutuhan Karier</h3>
    <p class="small">Beri tanda centang pada kolom <strong>SS</strong> (Sangat Sesuai), <strong>S</strong> (Sesuai), <strong>KS</strong> (Kurang Sesuai), atau <strong>TS</strong> (Tidak Sesuai).</p>
    <div class="table-wrap">
      <table class="table table-worksheet table-skrining">
        <thead>
          <tr>
            <th class="col-no">No.</th>
            <th>Pernyataan</th>
            <th class="col-opt">SS</th>
            <th class="col-opt">S</th>
            <th class="col-opt">KS</th>
            <th class="col-opt">TS</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($skrining['butir'] as $i => $b): ?>
            <tr>
              <td class="tabular col-no"><?= $i + 1 ?></td>
              <td><?= e($b['pernyataan']) ?></td>
              <td class="col-opt"><span class="check-box" aria-hidden="true"></span></td>
              <td class="col-opt"><span class="check-box" aria-hidden="true"></span></td>
              <td class="col-opt"><span class="check-box" aria-hidden="true"></span></td>
              <td class="col-opt"><span class="check-box" aria-hidden="true"></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="small muted">Referensi: Meitasari dkk. (2021); Permendikbud RI No. 111/2014; Hidayah dkk. (2022).</p>
  </div>

  <div class="card stack">
    <h3>Bagian B: Ringkasan 6 Tipe Minat Holland (RIASEC) & Refleksi Diri</h3>
    <div class="grid-2 small">
      <?php foreach ($riasec as $r): ?>
        <div><strong><?= e($r['kode']) ?> - <?= e($r['nama']) ?> (<?= e($r['indonesia']) ?>):</strong> <?= e($r['ringkas']) ?></div>
      <?php endforeach; ?>
    </div>
    <hr class="divider">
    <div class="stack" style="gap:14px">
      <div class="small">
        <strong>1. Keunggulan atau keterampilan yang saya miliki:</strong>
        <span class="write-line"></span>
        <span class="write-line"></span>
      </div>
      <div class="small">
        <strong>2. Pengalaman atau pencapaian yang membuat saya bangga:</strong>
        <span class="write-line"></span>
        <span class="write-line"></span>
      </div>
      <div class="small">
        <strong>3. Hal yang ingin saya kembangkan ke depan:</strong>
        <span class="write-line"></span>
        <span class="write-line"></span>
      </div>
    </div>
    <p class="small muted">Referensi: Holland (1997); Super (1980, 1990); Nulhusni dkk. (2021).</p>
  </div>

  <div class="card stack">
    <h3>Bagian C: Lembar Perbandingan 2 Profesi & Rencana Karier</h3>
    <div class="table-wrap">
      <table class="table table-worksheet table-compare">
        <thead>
          <tr>
            <th style="width:28%">Aspek</th>
            <th style="width:36%">Pilihan Profesi / Jurusan 1</th>
            <th style="width:36%">Pilihan Profesi / Jurusan 2</th>
          </tr>
        </thead>
        <tbody>
          <tr><td><strong>Nama profesi / jurusan</strong></td><td class="write-cell"></td><td class="write-cell"></td></tr>
          <tr><td><strong>Tugas utama & keterampilan</strong></td><td class="write-cell tall"></td><td class="write-cell tall"></td></tr>
          <tr><td><strong>Jalur pendidikan & syarat</strong></td><td class="write-cell tall"></td><td class="write-cell tall"></td></tr>
          <tr><td><strong>Hambatan & sumber bantuan</strong></td><td class="write-cell tall"></td><td class="write-cell tall"></td></tr>
        </tbody>
      </table>
    </div>
    <div class="stack" style="gap:14px">
      <div class="small">
        <strong>Langkah pertama saya dalam 7 hari ke depan:</strong>
        <span class="write-line"></span>
        <span class="write-line"></span>
      </div>
      <div class="small">
        <strong>Topik yang ingin saya diskusikan dengan Guru BK:</strong>
        <span class="write-line"></span>
        <span class="write-line"></span>
      </div>
    </div>
  </div>

  <div class="card stack">
    <h3>Bagian D: Refleksi Akhir</h3>
    <ol class="small worksheet-list">
      <?php foreach ($refleksi as $t): ?>
        <li>
          <strong><?= e($t) ?></strong>
          <span class="write-line"></span>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</div>

<?php render_footer('worksheets', is_logged_in()); ?>
