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
      <a href="<?= e(base_url(is_logged_in() ? (is_guru_bk() ? 'bk/dashboard.php' : 'pages/home.php') : 'index.php')) ?>" class="btn">Kembali</a>
    </div>
  </div>

  <div class="card card-accent">
    <h2>NEXTU (Next You, Better Future) - Lembar Kerja Luring Siswa</h2>
    <p class="small">Nama / Inisial: ______________________________ &nbsp;&nbsp; Kelas: _______________ &nbsp;&nbsp; Tanggal: _______________</p>
    <p class="small muted">Catatan Privasi: Lembar kerja ini bersifat rahasia dan hanya dibagikan kepada Guru BK sesuai persetujuan siswa (UU PDP No. 27/2022).</p>
  </div>

  <div class="card stack">
    <h3>Bagian A: Kuesioner Skrining Kebutuhan Karier</h3>
    <p class="small">Beri tanda centang pada kolom <strong>SS</strong> (Sangat Sesuai), <strong>S</strong> (Sesuai), <strong>KS</strong> (Kurang Sesuai), atau <strong>TS</strong> (Tidak Sesuai).</p>
    <table class="table">
      <thead>
        <tr>
          <th style="width:40px">No.</th>
          <th>Pernyataan</th>
          <th style="width:44px;text-align:center">SS</th>
          <th style="width:44px;text-align:center">S</th>
          <th style="width:44px;text-align:center">KS</th>
          <th style="width:44px;text-align:center">TS</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($skrining['butir'] as $i => $b): ?>
          <tr>
            <td class="tabular"><?= $i + 1 ?></td>
            <td><?= e($b['pernyataan']) ?></td>
            <td></td><td></td><td></td><td></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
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
    <p class="small"><strong>1. Keunggulan atau keterampilan yang saya miliki:</strong><br><br>__________________________________________________________________________________</p>
    <p class="small"><strong>2. Pengalaman atau pencapaian yang membuat saya bangga:</strong><br><br>__________________________________________________________________________________</p>
    <p class="small"><strong>3. Hal yang ingin saya kembangkan ke depan:</strong><br><br>__________________________________________________________________________________</p>
    <p class="small muted">Referensi: Holland (1997); Super (1980, 1990); Nulhusni dkk. (2021).</p>
  </div>

  <div class="card stack">
    <h3>Bagian C: Lembar Perbandingan 2 Profesi & Rencana Karier</h3>
    <table class="table">
      <thead>
        <tr>
          <th style="width:28%">Aspek</th>
          <th>Pilihan Profesi / Jurusan 1</th>
          <th>Pilihan Profesi / Jurusan 2</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>Nama profesi / jurusan</td><td>&nbsp;</td><td>&nbsp;</td></tr>
        <tr><td>Tugas utama & keterampilan</td><td>&nbsp;<br>&nbsp;</td><td>&nbsp;<br>&nbsp;</td></tr>
        <tr><td>Jalur pendidikan & syarat</td><td>&nbsp;<br>&nbsp;</td><td>&nbsp;<br>&nbsp;</td></tr>
        <tr><td>Hambatan & sumber bantuan</td><td>&nbsp;<br>&nbsp;</td><td>&nbsp;<br>&nbsp;</td></tr>
      </tbody>
    </table>
    <p class="small"><strong>Langkah pertama saya dalam 7 hari ke depan:</strong><br><br>__________________________________________________________________________________</p>
    <p class="small"><strong>Topik yang ingin saya diskusikan dengan Guru BK:</strong><br><br>__________________________________________________________________________________</p>
  </div>

  <div class="card stack">
    <h3>Bagian D: Refleksi Akhir</h3>
    <ol class="small">
      <?php foreach ($refleksi as $t): ?>
        <li style="margin-bottom:14px"><?= e($t) ?><br>______________________________________________________________________________</li>
      <?php endforeach; ?>
    </ol>
  </div>
</div>

<?php render_footer('worksheets', is_logged_in()); ?>
