<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';

$guru = require_guru_bk();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $idKonsul = (int)($_POST['id_konsultasi'] ?? 0);
    $status = (string)($_POST['status_konsultasi'] ?? 'menunggu');
    $balasan = trim((string)($_POST['balasan_guru_bk'] ?? ''));

    if ($idKonsul > 0 && in_array($status, ['menunggu', 'dijadwalkan', 'selesai'], true)) {
        $upd = $pdo->prepare(
            'UPDATE konsultasi_bk
             SET status_konsultasi = ?, balasan_guru_bk = ?, id_guru_penanggap = ?
             WHERE id_konsultasi = ?'
        );
        $upd->execute([$status, mb_substr($balasan, 0, 1500), (int)$guru['id_pengguna'], $idKonsul]);
        set_flash('ok', 'Status dan tanggapan konsultasi berhasil disimpan. Siswa langsung dapat membacanya di akun mereka.');
    }
    redirect('bk/consultations.php');
}

$filterStatus = (string)($_GET['status'] ?? 'semua');
if (!in_array($filterStatus, ['semua', 'menunggu', 'dijadwalkan', 'selesai'], true)) {
    $filterStatus = 'semua';
}

$sql = "SELECT k.*, p.nama_lengkap, p.jenjang_kelas, p.asal_sekolah
        FROM konsultasi_bk k
        JOIN pengguna p ON p.id_pengguna = k.id_pengguna";
$params = [];
if ($filterStatus !== 'semua') {
    $sql .= ' WHERE k.status_konsultasi = ?';
    $params[] = $filterStatus;
}
$sql .= " ORDER BY FIELD(k.status_konsultasi, 'menunggu', 'dijadwalkan', 'selesai'), k.dibuat_pada DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$list = $stmt->fetchAll();

render_header('Kelola Konsultasi Guru BK', 'bk_consultations');
?>

<div class="stack stack-lg">
  <div class="page-header" style="margin-bottom:0">
    <div>
      <h1>Manajemen Konsultasi Guru BK</h1>
      <p class="page-subtitle">Tinjau pengajuan jadwal dan topik spesifik siswa, ubah status, dan kirim balasan pendampingan.</p>
    </div>
  </div>

  <div class="tab-grid">
    <?php foreach (['semua' => 'Semua', 'menunggu' => 'Menunggu', 'dijadwalkan' => 'Dijadwalkan', 'selesai' => 'Selesai'] as $k => $lbl): ?>
      <a href="<?= e(base_url('bk/consultations.php?status=' . $k)) ?>" class="tab-btn<?= $filterStatus === $k ? ' active' : '' ?>"><?= e($lbl) ?></a>
    <?php endforeach; ?>
  </div>

  <?php if (empty($list)): ?>
    <div class="card">
      <p class="small muted">Belum ada data konsultasi pada kategori ini.</p>
    </div>
  <?php else: ?>
    <div class="stack">
      <?php foreach ($list as $k):
        $topik = json_decode_arr($k['topik_json']);
        $siap = json_decode_arr($k['kesiapan_bahan_json']);
        $st = $k['status_konsultasi'];
        $cls = $st === 'selesai' ? 'card-ok' : ($st === 'dijadwalkan' ? 'card-accent' : 'card-warn');
      ?>
        <article id="konsul-<?= (int)$k['id_konsultasi'] ?>" class="card <?= $cls ?> stack">
          <div class="row between">
            <div>
              <h3 style="margin:0"><?= e($k['nama_lengkap']) ?> <span class="small muted">(<?= e($k['jenjang_kelas'] ?? '-') ?>)</span></h3>
              <div class="small muted">Diajukan <?= e(format_tanggal_id($k['dibuat_pada'], true)) ?> | Usulan jadwal: <strong><?= e(trim(($k['hari_usulan'] ?: '-') . ', ' . ($k['waktu_usulan'] ?: '-'))) ?></strong></div>
            </div>
            <a href="<?= e(base_url('bk/student_report.php?id=' . (int)$k['id_pengguna'])) ?>" class="btn btn-sm">Lihat Rapor Siswa</a>
          </div>

          <div class="small muted">
            Kesiapan bahan:
            Skrining (<?= !empty($siap['skrining']) ? 'Siap' : 'Belum' ?>),
            Tes Holland (<?= !empty($siap['holland']) ? 'Siap' : 'Belum' ?>),
            Eksplorasi (<?= !empty($siap['eksplorasi']) ? 'Siap' : 'Belum' ?>),
            Rencana (<?= !empty($siap['rencana']) ? 'Siap' : 'Belum' ?>)
          </div>

          <?php if (!empty($topik)): ?>
            <div>
              <div class="small muted">Topik spesifik yang dipilih siswa:</div>
              <ul class="small">
                <?php foreach ($topik as $t): ?><li><?= e($t) ?></li><?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <?php if (!empty($k['pesan_siswa'])): ?>
            <div class="small">
              <strong>Pesan siswa:</strong><br>
              <?= nl2br(e($k['pesan_siswa'])) ?>
            </div>
          <?php endif; ?>

          <form method="post" class="stack" style="border-top:1px solid var(--border);padding-top:12px">
            <?= csrf_field() ?>
            <input type="hidden" name="id_konsultasi" value="<?= (int)$k['id_konsultasi'] ?>">
            <div class="grid-2">
              <div class="field">
                <label for="st-<?= (int)$k['id_konsultasi'] ?>">Status konsultasi</label>
                <select class="input" id="st-<?= (int)$k['id_konsultasi'] ?>" name="status_konsultasi">
                  <?php foreach (['menunggu' => 'Menunggu', 'dijadwalkan' => 'Dijadwalkan', 'selesai' => 'Selesai'] as $sv => $sl): ?>
                    <option value="<?= e($sv) ?>"<?= $st === $sv ? ' selected' : '' ?>><?= e($sl) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="field">
                <label for="balas-<?= (int)$k['id_konsultasi'] ?>">Balasan / catatan jadwal untuk siswa</label>
                <textarea class="input" id="balas-<?= (int)$k['id_konsultasi'] ?>" name="balasan_guru_bk" rows="2" maxlength="1500" placeholder="Contoh: Silakan datang ke ruang BK hari Rabu jam istirahat pertama..."><?= e($k['balasan_guru_bk'] ?? '') ?></textarea>
              </div>
            </div>
            <div>
              <button type="submit" class="btn btn-primary btn-sm">Simpan Tanggapan</button>
            </div>
          </form>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<?php render_footer('bk_consultations'); ?>
