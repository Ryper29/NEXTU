<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/scoring.php';
require_once __DIR__ . '/../data/theories_materials.php';
require_once __DIR__ . '/../data/holland_items.php';
require_once __DIR__ . '/../data/careers.php';

$user = require_siswa();
$idPengguna = (int)$user['id_pengguna'];
$cid = (string)($_GET['id'] ?? '');
$profesi = cari_profesi($cid);

if (!$profesi) {
    set_flash('error', 'Profesi yang dicari tidak ditemukan.');
    redirect('pages/explore.php');
}

$pdo = db();
$expStmt = $pdo->prepare('SELECT * FROM eksplorasi_karier WHERE id_pengguna = ?');
$expStmt->execute([$idPengguna]);
$exp = $expStmt->fetch() ?: null;

$seen = json_decode_arr($exp['profesi_dilihat_json'] ?? null);
$cmp = json_decode_arr($exp['profesi_dibandingkan_json'] ?? null);
$ratings = json_decode_arr($exp['penilaian_profesi_json'] ?? null);
$qBk = (string)($exp['pertanyaan_untuk_bk'] ?? '');

// Catat profesi sebagai sudah dilihat
if (!in_array($cid, $seen, true)) {
    $seen[] = $cid;
    $up = $pdo->prepare(
        'INSERT INTO eksplorasi_karier (id_pengguna, profesi_dilihat_json, profesi_dibandingkan_json, penilaian_profesi_json, pertanyaan_untuk_bk)
         VALUES (?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE profesi_dilihat_json = VALUES(profesi_dilihat_json)'
    );
    $up->execute([$idPengguna, json_encode(array_values($seen)), json_encode(array_values($cmp)), json_encode($ratings), $qBk]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'toggle_banding') {
        $pos = array_search($cid, $cmp, true);
        if ($pos !== false) {
            array_splice($cmp, $pos, 1);
            set_flash('info', $profesi['nama'] . ' dilepas dari perbandingan.');
        } else {
            $cmp[] = $cid;
            if (count($cmp) > 2) array_shift($cmp);
            set_flash('ok', $profesi['nama'] . ' masuk ke daftar perbandingan.');
        }
        $up = $pdo->prepare('UPDATE eksplorasi_karier SET profesi_dibandingkan_json = ? WHERE id_pengguna = ?');
        $up->execute([json_encode(array_values($cmp)), $idPengguna]);
        redirect('pages/career_detail.php?id=' . urlencode($cid));
    } elseif ($aksi === 'jadikan_cita') {
        $up = $pdo->prepare(
            'INSERT INTO rencana_karier (id_pengguna, target_karier, langkah_konkret_json)
             VALUES (?, ?, \'[""]\')
             ON DUPLICATE KEY UPDATE target_karier = VALUES(target_karier)'
        );
        $up->execute([$idPengguna, $profesi['nama']]);
        set_flash('ok', $profesi['nama'] . ' telah dimasukkan ke target karier di Rencana Karier Saya.');
        redirect('pages/plan.php');
    }
}

$tesStmt = $pdo->prepare('SELECT jawaban_json FROM hasil_tes_holland WHERE id_pengguna = ?');
$tesStmt->execute([$idPengguna]);
$tes = $tesStmt->fetch() ?: null;
$afinitas = null;
if ($tes) {
    $h = hitung_skor_holland(json_decode_arr($tes['jawaban_json']), data_holland());
    $afinitas = hitung_afinitas_riasec($profesi['tipe'], $h['persen']);
}

$riasec = data_riasec();
$utama = $riasec[$profesi['tipe'][0]];
$isCmp = in_array($cid, $cmp, true);

render_header($profesi['nama'], 'explore');
?>

<div class="stack stack-lg">
  <div class="row between">
    <a href="<?= e(base_url('pages/explore.php')) ?>" class="btn btn-sm">Kembali ke Katalog</a>
    <a href="<?= e(base_url('pages/compare.php')) ?>" class="btn btn-sm">Lembar Perbandingan (<?= count($cmp) ?>/2)</a>
  </div>

  <div class="card" style="border-left:4px solid <?= e($utama['warna']) ?>">
    <div class="small muted"><?= e($profesi['bidang']) ?></div>
    <h1><?= e($profesi['nama']) ?></h1>
    <p><?= e($profesi['ringkasan']) ?></p>
    <div class="meta-line" style="margin-top:8px">
      <span>Tipe Minat Terkait:
        <strong><?= e(implode(', ', array_map(fn($t) => $t . ' (' . $riasec[$t]['indonesia'] . ')', $profesi['tipe']))) ?></strong>
      </span>
    </div>
    <?php if ($afinitas !== null): ?>
      <p class="small text-ok" style="margin-top:8px">Kesesuaian dengan hasil tes minatmu: <?= e(label_kecocokan($afinitas)) ?>.</p>
    <?php endif; ?>
  </div>

  <div class="grid-2">
    <div class="card">
      <h3>Tugas Utama Sehari-hari</h3>
      <ul>
        <?php foreach ($profesi['tugas'] as $t): ?>
          <li><?= e($t) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="card">
      <h3>Keterampilan yang Dibutuhkan</h3>
      <div class="chip-list" style="margin-top:8px">
        <?php foreach ($profesi['keterampilan'] as $k): ?>
          <span class="chip" style="cursor:default"><?= e($k) ?></span>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="card">
      <h3>Jalur Pendidikan & Persiapan</h3>
      <p class="small"><?= e($profesi['jalur_pendidikan']) ?></p>
    </div>

    <div class="card">
      <h3>Tempat Bekerja</h3>
      <p class="small"><?= e($profesi['tempat_kerja']) ?></p>
    </div>
  </div>

  <div class="card card-ok">
    <h3>Prospek Pekerjaan</h3>
    <p><?= e($profesi['prospek_kerja']) ?></p>
    <p class="small muted" style="margin-top:6px">Selalu periksa syarat terbaru di laman resmi perguruan tinggi atau organisasi profesi terkait.</p>
  </div>

  <div class="row">
    <form method="post" style="margin:0">
      <?= csrf_field() ?>
      <input type="hidden" name="aksi" value="toggle_banding">
      <button type="submit" class="btn"><?= $isCmp ? 'Lepas dari Perbandingan' : 'Tambah ke Perbandingan' ?></button>
    </form>
    <form method="post" style="margin:0">
      <?= csrf_field() ?>
      <input type="hidden" name="aksi" value="jadikan_cita">
      <button type="submit" class="btn btn-primary">Jadikan Target di Rencana Karier</button>
    </form>
  </div>
</div>

<?php render_footer('explore'); ?>
