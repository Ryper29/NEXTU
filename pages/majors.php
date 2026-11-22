<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/scoring.php';
require_once __DIR__ . '/../data/theories_materials.php';
require_once __DIR__ . '/../data/holland_items.php';
require_once __DIR__ . '/../data/majors.php';

$user = require_siswa();
$idPengguna = (int)$user['id_pengguna'];
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $aksi = $_POST['aksi'] ?? '';
    $jid = (string)($_POST['kode_jurusan'] ?? '');
    $jurusanObj = cari_jurusan($jid);
    if ($jurusanObj) {
        if ($aksi === 'toggle_simpan') {
            $cek = $pdo->prepare('SELECT id_simpan_jurusan FROM jurusan_tersimpan WHERE id_pengguna = ? AND kode_jurusan = ?');
            $cek->execute([$idPengguna, $jid]);
            if ($cek->fetch()) {
                $del = $pdo->prepare('DELETE FROM jurusan_tersimpan WHERE id_pengguna = ? AND kode_jurusan = ?');
                $del->execute([$idPengguna, $jid]);
                set_flash('info', $jurusanObj['nama'] . ' dilepas dari daftar pertimbangan.');
            } else {
                $ins = $pdo->prepare('INSERT IGNORE INTO jurusan_tersimpan (id_pengguna, kode_jurusan) VALUES (?, ?)');
                $ins->execute([$idPengguna, $jid]);
                set_flash('ok', $jurusanObj['nama'] . ' disimpan ke daftar pertimbangan.');
            }
            redirect('pages/majors.php');
        } elseif ($aksi === 'pakai_rencana') {
            $up = $pdo->prepare(
                'INSERT INTO rencana_karier (id_pengguna, pilihan_jurusan, langkah_konkret_json)
                 VALUES (?, ?, \'[""]\')
                 ON DUPLICATE KEY UPDATE pilihan_jurusan = VALUES(pilihan_jurusan)'
            );
            $up->execute([$idPengguna, $jurusanObj['nama']]);
            set_flash('ok', $jurusanObj['nama'] . ' dipilih sebagai target jurusan di Rencana Karier.');
            redirect('pages/plan.php');
        }
    }
}

$jStmt = $pdo->prepare('SELECT kode_jurusan FROM jurusan_tersimpan WHERE id_pengguna = ?');
$jStmt->execute([$idPengguna]);
$savedIds = array_column($jStmt->fetchAll(), 'kode_jurusan');

$tesStmt = $pdo->prepare('SELECT jawaban_json, kode_minat FROM hasil_tes_holland WHERE id_pengguna = ?');
$tesStmt->execute([$idPengguna]);
$tes = $tesStmt->fetch() ?: null;

$persenRiasec = [];
if ($tes) {
    $h = hitung_skor_holland(json_decode_arr($tes['jawaban_json']), data_holland());
    $persenRiasec = $h['persen'];
}

$riasec = data_riasec();
$majors = data_jurusan();
foreach ($majors as &$m) {
    $m['afinitas'] = $tes ? hitung_afinitas_riasec($m['tipe'], $persenRiasec) : 0.0;
}
unset($m);

if ($tes) {
    usort($majors, fn($a, $b) => $b['afinitas'] <=> $a['afinitas']);
}

render_header('Rekomendasi Jurusan', 'majors');
?>

<div class="stack stack-lg">
  <div class="page-header" style="margin-bottom:0">
    <div>
      <h1>Rekomendasi Jurusan & Bidang Studi</h1>
      <p class="page-subtitle">
        <?= $tes
          ? 'Kode minatmu ' . e($tes['kode_minat']) . '. Daftar 16 jurusan di bawah ini diurutkan dari yang paling dekat dengan profil minatmu.'
          : 'Kerjakan Tes Minat Holland terlebih dahulu agar daftar jurusan otomatis terurut sesuai kecenderungan minatmu.' ?>
      </p>
    </div>
    <a href="<?= e(base_url('pages/materials.php?topik=pertimbangkan_jurusan')) ?>" class="btn btn-sm">Materi Pilih Jurusan</a>
  </div>

  <div class="card card-warn">
    <p class="small">
      <strong>Bahan pertimbangan, bukan keputusan mutlak:</strong> pilihan jurusan sebaiknya tidak hanya mengikuti tren atau teman.
      Pertimbangkan minat dan kemampuan, syarat masuk, biaya, lokasi, dukungan keluarga, serta simpan 2 sampai 3 jurusan alternatif.
    </p>
  </div>

  <div class="card stack" style="gap:12px">
    <div class="field">
      <label for="cari-jurusan">Cari nama jurusan, rumpun ilmu, atau mata pelajaran pendukung</label>
      <input type="search" id="cari-jurusan" class="input" data-catalog-search placeholder="Contoh: BKPI, psikologi, informatika, akuntansi, biologi...">
    </div>
    <div class="chip-list">
      <button type="button" class="chip active" data-catalog-filter="ALL">Semua (16)</button>
      <?php foreach ($riasec as $kode => $r): ?>
        <button type="button" class="chip" data-catalog-filter="<?= e($kode) ?>"><?= e($kode) ?> - <?= e($r['indonesia']) ?></button>
      <?php endforeach; ?>
    </div>
  </div>

  <div id="catalog-empty" class="card" hidden>
    <p class="muted">Tidak ada jurusan yang sesuai dengan pencarianmu.</p>
  </div>

  <div class="stack">
    <?php foreach ($majors as $m):
      $isSaved = in_array($m['id'], $savedIds, true);
      $utama = $riasec[$m['tipe'][0]];
      $blob = $m['nama'] . ' ' . $m['rumpun'] . ' ' . $m['ruang_lingkup'] . ' ' . $m['mapel_pendukung'] . ' ' . $m['prospek_studi'];
    ?>
      <article class="card stack"
        style="border-left:3px solid <?= e($utama['warna']) ?>"
        data-catalog-item
        data-types="<?= e(implode(',', $m['tipe'])) ?>"
        data-search-text="<?= e($blob) ?>">
        <div class="row between">
          <div>
            <div class="small muted"><?= e($m['rumpun']) ?> - Tipe <?= e(implode('/', $m['tipe'])) ?></div>
            <h3 style="margin:2px 0 0"><?= e($m['nama']) ?></h3>
          </div>
          <?php if ($tes): ?>
            <span class="small <?= $m['afinitas'] >= 72 ? 'text-ok' : 'muted' ?>"><?= e(label_kecocokan($m['afinitas'])) ?></span>
          <?php endif; ?>
        </div>

        <p class="small"><?= e($m['ruang_lingkup']) ?></p>

        <div class="grid-3 small">
          <div>
            <strong>Mata pelajaran pendukung</strong>
            <p class="small"><?= e($m['mapel_pendukung']) ?></p>
          </div>
          <div>
            <strong>Jalur persiapan SMP/SMA</strong>
            <p class="small"><?= e($m['jalur_persiapan']) ?></p>
          </div>
          <div>
            <strong>Prospek bidang studi</strong>
            <p class="small"><?= e($m['prospek_studi']) ?></p>
          </div>
        </div>

        <div class="row">
          <form method="post" style="margin:0">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="toggle_simpan">
            <input type="hidden" name="kode_jurusan" value="<?= e($m['id']) ?>">
            <button type="submit" class="btn btn-sm<?= $isSaved ? ' btn-primary' : '' ?>">
              <?= $isSaved ? 'Tersimpan di Pertimbangan' : 'Simpan ke Pertimbangan' ?>
            </button>
          </form>
          <form method="post" style="margin:0">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="pakai_rencana">
            <input type="hidden" name="kode_jurusan" value="<?= e($m['id']) ?>">
            <button type="submit" class="btn btn-sm">Gunakan di Rencana Karier</button>
          </form>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</div>

<?php render_footer('majors'); ?>
