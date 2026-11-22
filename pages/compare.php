<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../data/theories_materials.php';
require_once __DIR__ . '/../data/careers.php';

$user = require_siswa();
$idPengguna = (int)$user['id_pengguna'];

$pdo = db();
$stmt = $pdo->prepare('SELECT * FROM eksplorasi_karier WHERE id_pengguna = ?');
$stmt->execute([$idPengguna]);
$exp = $stmt->fetch() ?: null;

$seen = json_decode_arr($exp['profesi_dilihat_json'] ?? null);
$cmp = json_decode_arr($exp['profesi_dibandingkan_json'] ?? null);
$ratings = json_decode_arr($exp['penilaian_profesi_json'] ?? null);
$qBk = (string)($exp['pertanyaan_untuk_bk'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    foreach ($cmp as $cid) {
        if (isset($_POST['rating_' . $cid])) {
            $ratings[$cid] = max(1, min(5, (int)$_POST['rating_' . $cid]));
        }
    }
    $qBk = mb_substr(trim((string)($_POST['pertanyaan_untuk_bk'] ?? '')), 0, 800);

    $up = $pdo->prepare(
        'INSERT INTO eksplorasi_karier (id_pengguna, profesi_dilihat_json, profesi_dibandingkan_json, penilaian_profesi_json, pertanyaan_untuk_bk)
         VALUES (?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE
           penilaian_profesi_json = VALUES(penilaian_profesi_json),
           pertanyaan_untuk_bk = VALUES(pertanyaan_untuk_bk)'
    );
    $up->execute([$idPengguna, json_encode($seen), json_encode($cmp), json_encode($ratings), $qBk]);
    set_flash('ok', 'Catatan Lembar Eksplorasi dan perbandingan profesi berhasil disimpan.');
    redirect('pages/compare.php');
}

$profesiBanding = array_values(array_filter(array_map('cari_profesi', $cmp)));
$riasec = data_riasec();

render_header('Lembar Eksplorasi & Perbandingan Profesi', 'explore');
?>

<div class="stack stack-lg">
  <div class="page-header" style="margin-bottom:0">
    <div>
      <h1>Lembar Eksplorasi: Perbandingan 2 Profesi</h1>
      <p class="page-subtitle">Bandingkan dua pilihan profesi secara tenang untuk melihat kecocokan tugas, jalur studi, dan prospeknya.</p>
    </div>
    <a href="<?= e(base_url('pages/explore.php')) ?>" class="btn btn-sm">Ubah Pilihan Profesi</a>
  </div>

  <?php if (count($profesiBanding) < 2): ?>
    <div class="card card-warn stack">
      <h3>Pilih 2 Profesi Terlebih Dahulu</h3>
      <p class="small">Kamu baru memilih <?= count($profesiBanding) ?> profesi. Kembali ke katalog Eksplorasi Karier lalu klik tombol <strong>Bandingkan</strong> pada dua profesi yang ingin kamu tinjau.</p>
      <div><a href="<?= e(base_url('pages/explore.php')) ?>" class="btn btn-primary">Pilih Profesi di Katalog</a></div>
    </div>
  <?php else: ?>
    <div class="card table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th style="width:22%">Aspek Perbandingan</th>
            <th><?= e($profesiBanding[0]['nama']) ?></th>
            <th><?= e($profesiBanding[1]['nama']) ?></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Bidang & Tipe RIASEC</strong></td>
            <?php foreach ($profesiBanding as $p): ?>
              <td>
                <?= e($p['bidang']) ?><br>
                <span class="small muted"><?= e(implode(', ', array_map(fn($t) => $t . ' (' . $riasec[$t]['indonesia'] . ')', $p['tipe']))) ?></span>
              </td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Tugas utama</strong></td>
            <?php foreach ($profesiBanding as $p): ?>
              <td><ul><?php foreach ($p['tugas'] as $t): ?><li><?= e($t) ?></li><?php endforeach; ?></ul></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Keterampilan utama</strong></td>
            <?php foreach ($profesiBanding as $p): ?>
              <td><?= e(implode(', ', $p['keterampilan'])) ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Jalur pendidikan</strong></td>
            <?php foreach ($profesiBanding as $p): ?>
              <td><?= e($p['jalur_pendidikan']) ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Tempat bekerja</strong></td>
            <?php foreach ($profesiBanding as $p): ?>
              <td><?= e($p['tempat_kerja']) ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Prospek kerja</strong></td>
            <?php foreach ($profesiBanding as $p): ?>
              <td><?= e($p['prospek_kerja']) ?></td>
            <?php endforeach; ?>
          </tr>
        </tbody>
      </table>
    </div>

    <form method="post" class="card stack">
      <?= csrf_field() ?>
      <h2>Penilaian & Pertanyaan Eksplorasiku</h2>
      <div class="grid-2">
        <?php foreach ($profesiBanding as $p):
          $val = (int)($ratings[$p['id']] ?? 0);
        ?>
          <div class="field">
            <label>Tingkat ketertarikanmu pada <?= e($p['nama']) ?></label>
            <div class="rating-grid" role="radiogroup" aria-label="Ketertarikan pada <?= e($p['nama']) ?>">
              <?php
              $opsiBintang = [1 => 'Sangat Rendah', 2 => 'Rendah', 3 => 'Cukup', 4 => 'Tinggi', 5 => 'Sangat Tinggi'];
              foreach ($opsiBintang as $n => $lbl):
              ?>
                <label class="rating-opt<?= $val === $n ? ' active' : '' ?>" title="<?= e($lbl) ?>">
                  <input type="radio" name="rating_<?= e($p['id']) ?>" value="<?= $n ?>"<?= $val === $n ? ' checked' : '' ?>>
                  <span class="tabular" style="font-size:1.05rem"><?= $n ?></span>
                  <span style="font-size:0.7rem;opacity:0.88"><?= e($lbl) ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="field">
        <label for="tanya-bk">Pertanyaan untuk Guru BK atau keluarga setelah membandingkan kedua profesi ini</label>
        <textarea class="input" id="tanya-bk" name="pertanyaan_untuk_bk" rows="3" maxlength="800" placeholder="Tuliskan hal yang masih ingin kamu tanyakan..."><?= e($qBk) ?></textarea>
      </div>

      <div class="row between">
        <button type="submit" class="btn btn-primary">Simpan Lembar Eksplorasi</button>
        <a href="<?= e(base_url('pages/majors.php')) ?>" class="btn">Lanjut ke Rekomendasi Jurusan</a>
      </div>
    </form>
  <?php endif; ?>
</div>

<?php render_footer('explore'); ?>
