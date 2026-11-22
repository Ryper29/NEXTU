<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/scoring.php';

$guru = require_guru_bk();
$pdo = db();

$totalSiswa = (int)$pdo->query("SELECT COUNT(*) FROM pengguna WHERE peran = 'siswa'")->fetchColumn();
$sudahSkrining = (int)$pdo->query('SELECT COUNT(*) FROM hasil_skrining')->fetchColumn();
$sudahHolland = (int)$pdo->query('SELECT COUNT(*) FROM hasil_tes_holland')->fetchColumn();
$sudahRencana = (int)$pdo->query('SELECT COUNT(*) FROM rencana_karier')->fetchColumn();
$konsulMenunggu = (int)$pdo->query("SELECT COUNT(*) FROM konsultasi_bk WHERE status_konsultasi = 'menunggu'")->fetchColumn();

$evalRow = $pdo->query('SELECT COUNT(*) AS n, COALESCE(SUM(total_skor), 0) AS sum_skor FROM evaluasi_aplikasi')->fetch();
$evalN = (int)($evalRow['n'] ?? 0);
$evalPct = $evalN > 0 ? round(((int)$evalRow['sum_skor'] / ($evalN * 18 * 4)) * 100, 2) : 0.0;
$evalKat = $evalN > 0 ? kategori_evaluasi($evalPct) : '-';

$siswaTerbaru = $pdo->query(
    "SELECT p.id_pengguna, p.nama_lengkap, p.jenjang_kelas, p.asal_sekolah, p.dibuat_pada,
            h.kode_minat,
            (SELECT COUNT(*) FROM hasil_skrining s WHERE s.id_pengguna = p.id_pengguna) AS ada_skrining,
            (SELECT COUNT(*) FROM rencana_karier r WHERE r.id_pengguna = p.id_pengguna) AS ada_rencana
     FROM pengguna p
     LEFT JOIN hasil_tes_holland h ON h.id_pengguna = p.id_pengguna
     WHERE p.peran = 'siswa'
     ORDER BY p.dibuat_pada DESC
     LIMIT 8"
)->fetchAll();

$konsulTerbaru = $pdo->query(
    "SELECT k.id_konsultasi, k.id_pengguna, k.hari_usulan, k.waktu_usulan, k.status_konsultasi, k.dibuat_pada,
            p.nama_lengkap, p.jenjang_kelas
     FROM konsultasi_bk k
     JOIN pengguna p ON p.id_pengguna = k.id_pengguna
     ORDER BY FIELD(k.status_konsultasi, 'menunggu', 'dijadwalkan', 'selesai'), k.dibuat_pada DESC
     LIMIT 5"
)->fetchAll();

render_header('Dashboard Guru BK', 'bk_dashboard');
?>

<div class="stack stack-lg">
  <div class="page-header" style="margin-bottom:0">
    <div>
      <h1>Dashboard Guru BK / Peneliti</h1>
      <p class="page-subtitle">Selamat datang, <?= e(rtrim((string)$guru['nama_lengkap'], '.')) ?>. Pantau progres bimbingan karier siswa, tinjau Rapor Karier Terpadu, tanggapi konsultasi, dan lihat rekap evaluasi.</p>
    </div>
    <div class="row">
      <a href="<?= e(base_url('bk/students.php')) ?>" class="btn btn-primary btn-sm">Semua Siswa</a>
      <a href="<?= e(base_url('bk/evaluations.php')) ?>" class="btn btn-sm">Rekap Evaluasi</a>
    </div>
  </div>

  <div class="grid-4">
    <div class="card stat-card">
      <div class="stat-label">Total siswa terdaftar</div>
      <div class="stat-value"><?= $totalSiswa ?></div>
      <div class="small muted tabular">Skrining: <?= $sudahSkrining ?> siswa</div>
    </div>
    <div class="card stat-card">
      <div class="stat-label">Selesai Tes Holland</div>
      <div class="stat-value"><?= $sudahHolland ?></div>
      <div class="small muted tabular">Rencana karier: <?= $sudahRencana ?> siswa</div>
    </div>
    <div class="card stat-card">
      <div class="stat-label">Konsultasi menunggu</div>
      <div class="stat-value <?= $konsulMenunggu > 0 ? 'text-warn' : '' ?>"><?= $konsulMenunggu ?></div>
      <div class="small muted"><a href="<?= e(base_url('bk/consultations.php')) ?>">Kelola jadwal BK</a></div>
    </div>
    <div class="card stat-card">
      <div class="stat-label">Nilai evaluasi NEXTU</div>
      <div class="stat-value"><?= $evalN > 0 ? e((string)$evalPct) . '%' : '-' ?></div>
      <div class="small muted"><?= $evalN > 0 ? e($evalKat) . ' (N=' . $evalN . ')' : 'Belum ada responden' ?></div>
    </div>
  </div>

  <div class="card stack">
    <div class="row between">
      <h2 style="margin:0">Siswa Terbaru & Akses Rapor Karier</h2>
      <a href="<?= e(base_url('bk/students.php')) ?>" class="small">Lihat semua siswa</a>
    </div>
    <?php if (empty($siswaTerbaru)): ?>
      <p class="small muted">Belum ada siswa yang mendaftar.</p>
    <?php else: ?>
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>Nama siswa</th>
              <th>Jenjang kelas</th>
              <th>Skrining</th>
              <th>Kode RIASEC</th>
              <th>Rencana karier</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($siswaTerbaru as $s): ?>
              <tr>
                <td>
                  <strong><?= e($s['nama_lengkap']) ?></strong>
                  <?php if (!empty($s['asal_sekolah'])): ?>
                    <div class="small muted"><?= e($s['asal_sekolah']) ?></div>
                  <?php endif; ?>
                </td>
                <td><?= e($s['jenjang_kelas'] ?? '-') ?></td>
                <td><span class="small <?= $s['ada_skrining'] ? 'text-ok' : 'muted' ?>"><?= $s['ada_skrining'] ? 'Sudah' : 'Belum' ?></span></td>
                <td><strong><?= e($s['kode_minat'] ?? '-') ?></strong></td>
                <td><span class="small <?= $s['ada_rencana'] ? 'text-ok' : 'muted' ?>"><?= $s['ada_rencana'] ? 'Tersusun' : 'Belum' ?></span></td>
                <td>
                  <a href="<?= e(base_url('bk/student_report.php?id=' . (int)$s['id_pengguna'])) ?>" class="btn btn-sm">Lihat Rapor</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <div class="card stack">
    <div class="row between">
      <h2 style="margin:0">Pengajuan Konsultasi Terbaru</h2>
      <a href="<?= e(base_url('bk/consultations.php')) ?>" class="small">Kelola semua konsultasi</a>
    </div>
    <?php if (empty($konsulTerbaru)): ?>
      <p class="small muted">Belum ada pengajuan konsultasi dari siswa.</p>
    <?php else: ?>
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>Siswa</th>
              <th>Usulan jadwal</th>
              <th>Tanggal pengajuan</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($konsulTerbaru as $k):
              $st = $k['status_konsultasi'];
              $cls = $st === 'selesai' ? 'text-ok' : ($st === 'dijadwalkan' ? 'text-accent' : 'text-warn');
            ?>
              <tr>
                <td><strong><?= e($k['nama_lengkap']) ?></strong> <span class="small muted">(<?= e($k['jenjang_kelas'] ?? '-') ?>)</span></td>
                <td><?= e(trim(($k['hari_usulan'] ?: '-') . ', ' . ($k['waktu_usulan'] ?: '-'))) ?></td>
                <td class="tabular small"><?= e(format_tanggal_id($k['dibuat_pada'], true)) ?></td>
                <td><span class="small <?= $cls ?>"><?= e(ucfirst($st)) ?></span></td>
                <td><a href="<?= e(base_url('bk/consultations.php#konsul-' . (int)$k['id_konsultasi'])) ?>" class="btn btn-sm">Tanggapi</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php render_footer('bk_dashboard'); ?>
