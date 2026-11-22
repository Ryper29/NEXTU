<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';

require_guru_bk();
$pdo = db();

$cari = trim((string)($_GET['q'] ?? ''));
$kelas = trim((string)($_GET['kelas'] ?? ''));

$sql = "SELECT p.id_pengguna, p.nama_lengkap, p.nama_pengguna, p.jenjang_kelas, p.asal_sekolah, p.persetujuan_pada,
               h.kode_minat,
               (SELECT COUNT(*) FROM hasil_skrining s WHERE s.id_pengguna = p.id_pengguna) AS ada_skrining,
               (SELECT COUNT(*) FROM eksplorasi_karier e WHERE e.id_pengguna = p.id_pengguna) AS ada_eksplor,
               (SELECT COUNT(*) FROM jurusan_tersimpan j WHERE j.id_pengguna = p.id_pengguna) AS jml_jurusan,
               (SELECT COUNT(*) FROM rencana_karier r WHERE r.id_pengguna = p.id_pengguna) AS ada_rencana,
               (SELECT COUNT(*) FROM konsultasi_bk k WHERE k.id_pengguna = p.id_pengguna) AS jml_konsul
        FROM pengguna p
        LEFT JOIN hasil_tes_holland h ON h.id_pengguna = p.id_pengguna
        WHERE p.peran = 'siswa'";
$params = [];

if ($cari !== '') {
    $sql .= ' AND (p.nama_lengkap LIKE ? OR p.nama_pengguna LIKE ? OR p.asal_sekolah LIKE ?)';
    $like = '%' . $cari . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
if ($kelas !== '') {
    $sql .= ' AND p.jenjang_kelas = ?';
    $params[] = $kelas;
}
$sql .= ' ORDER BY p.nama_lengkap ASC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$siswaList = $stmt->fetchAll();

render_header('Daftar Siswa & Progres Karier', 'bk_students');
?>

<div class="stack stack-lg">
  <div class="page-header" style="margin-bottom:0">
    <div>
      <h1>Daftar Siswa & Akses Rapor Karier</h1>
      <p class="page-subtitle">Hanya Guru BK / Peneliti yang berwenang yang dapat meninjau Rapor Karier Terpadu milik masing-masing siswa.</p>
    </div>
  </div>

  <form method="get" class="card row">
    <div style="flex:1;min-width:200px">
      <label class="visually-hidden" for="bk-cari">Cari nama siswa</label>
      <input class="input" id="bk-cari" type="search" name="q" value="<?= e($cari) ?>" placeholder="Cari nama siswa, username, atau sekolah...">
    </div>
    <div style="min-width:180px">
      <label class="visually-hidden" for="bk-kelas">Filter kelas</label>
      <select class="input" id="bk-kelas" name="kelas">
        <option value="">Semua jenjang kelas</option>
        <?php foreach (daftar_jenjang_kelas() as $jk): ?>
          <option value="<?= e($jk) ?>"<?= $kelas === $jk ? ' selected' : '' ?>><?= e($jk) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="btn btn-primary">Filter</button>
    <?php if ($cari !== '' || $kelas !== ''): ?>
      <a href="<?= e(base_url('bk/students.php')) ?>" class="btn">Reset</a>
    <?php endif; ?>
  </form>

  <div class="card table-wrap">
    <?php if (empty($siswaList)): ?>
      <p class="small muted">Tidak ada data siswa yang cocok dengan kriteria pencarian.</p>
    <?php else: ?>
      <table class="table">
        <thead>
          <tr>
            <th>Siswa</th>
            <th>Kelas</th>
            <th>Skrining</th>
            <th>Tes Holland</th>
            <th>Jurusan</th>
            <th>Rencana</th>
            <th>Konsultasi</th>
            <th>Rapor</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($siswaList as $s): ?>
            <tr>
              <td>
                <strong><?= e($s['nama_lengkap']) ?></strong>
                <div class="small muted"><?= e($s['nama_pengguna']) ?><?= !empty($s['asal_sekolah']) ? ' - ' . e($s['asal_sekolah']) : '' ?></div>
              </td>
              <td><?= e($s['jenjang_kelas'] ?? '-') ?></td>
              <td class="small <?= $s['ada_skrining'] ? 'text-ok' : 'muted' ?>"><?= $s['ada_skrining'] ? 'Selesai' : 'Belum' ?></td>
              <td><strong><?= e($s['kode_minat'] ?? '-') ?></strong></td>
              <td class="tabular"><?= (int)$s['jml_jurusan'] ?></td>
              <td class="small <?= $s['ada_rencana'] ? 'text-ok' : 'muted' ?>"><?= $s['ada_rencana'] ? 'Tersusun' : 'Belum' ?></td>
              <td class="tabular"><?= (int)$s['jml_konsul'] ?></td>
              <td>
                <a href="<?= e(base_url('bk/student_report.php?id=' . (int)$s['id_pengguna'])) ?>" class="btn btn-primary btn-sm">Buka Rapor</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

<?php render_footer('bk_students'); ?>
