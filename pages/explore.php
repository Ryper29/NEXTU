<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/scoring.php';
require_once __DIR__ . '/../data/theories_materials.php';
require_once __DIR__ . '/../data/holland_items.php';
require_once __DIR__ . '/../data/careers.php';

$user = require_siswa();
$idPengguna = (int)$user['id_pengguna'];

$pdo = db();
$expStmt = $pdo->prepare('SELECT * FROM eksplorasi_karier WHERE id_pengguna = ?');
$expStmt->execute([$idPengguna]);
$exp = $expStmt->fetch() ?: null;

$seen = json_decode_arr($exp['profesi_dilihat_json'] ?? null);
$cmp = json_decode_arr($exp['profesi_dibandingkan_json'] ?? null);
$ratings = json_decode_arr($exp['penilaian_profesi_json'] ?? null);
$qBk = (string)($exp['pertanyaan_untuk_bk'] ?? '');

// Tangani aksi tambah/lepas perbandingan profesi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'toggle_banding') {
    if (verify_csrf()) {
        $cid = (string)($_POST['id_profesi'] ?? '');
        if (cari_profesi($cid) !== null) {
            $pos = array_search($cid, $cmp, true);
            if ($pos !== false) {
                array_splice($cmp, $pos, 1);
                set_flash('info', 'Profesi dilepas dari daftar perbandingan.');
            } else {
                $cmp[] = $cid;
                if (count($cmp) > 2) {
                    array_shift($cmp);
                }
                set_flash('ok', 'Profesi ditambahkan ke daftar perbandingan (maksimal 2 profesi).');
            }
            $up = $pdo->prepare(
                'INSERT INTO eksplorasi_karier (id_pengguna, profesi_dilihat_json, profesi_dibandingkan_json, penilaian_profesi_json, pertanyaan_untuk_bk)
                 VALUES (?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE profesi_dibandingkan_json = VALUES(profesi_dibandingkan_json)'
            );
            $up->execute([$idPengguna, json_encode(array_values($seen)), json_encode(array_values($cmp)), json_encode($ratings), $qBk]);
        }
    }
    redirect('pages/explore.php');
}

// Ambil profil RIASEC siswa jika sudah tes untuk mengurutkan otomatis
$tesStmt = $pdo->prepare('SELECT jawaban_json, kode_minat FROM hasil_tes_holland WHERE id_pengguna = ?');
$tesStmt->execute([$idPengguna]);
$tes = $tesStmt->fetch() ?: null;

$persenRiasec = [];
if ($tes) {
    $h = hitung_skor_holland(json_decode_arr($tes['jawaban_json']), data_holland());
    $persenRiasec = $h['persen'];
}

$riasec = data_riasec();
$profesiList = data_profesi();
foreach ($profesiList as &$p) {
    $p['afinitas'] = $tes ? hitung_afinitas_riasec($p['tipe'], $persenRiasec) : 0.0;
}
unset($p);

if ($tes) {
    usort($profesiList, fn($a, $b) => $b['afinitas'] <=> $a['afinitas']);
}

$namaBanding = array_map(fn($id) => cari_profesi($id)['nama'] ?? $id, $cmp);

render_header('Eksplorasi Karier (24 Profesi)', 'explore');
?>

<div class="stack stack-lg">
  <div class="page-header" style="margin-bottom:0">
    <div>
      <h1>Eksplorasi Karier</h1>
      <p class="page-subtitle">
        Jelajahi 24 profesi lintas 6 tipe minat RIASEC lengkap dengan tugas, jalur pendidikan, dan prospek kerja.
        <?= $tes ? 'Daftar ini sudah diurutkan mengikuti kode minatmu (' . e($tes['kode_minat']) . ').' : 'Kerjakan Tes Minat Holland agar daftar ini otomatis terurut sesuai minatmu.' ?>
      </p>
    </div>
    <a href="<?= e(base_url('pages/materials.php?topik=jelajahi_karier')) ?>" class="btn btn-sm">Baca Materi Eksplorasi</a>
  </div>

  <div class="card card-accent row between">
    <div>
      <div class="small muted">Lembar Perbandingan 2 Profesi</div>
      <strong><?= !empty($namaBanding) ? e(implode(' vs ', $namaBanding)) : 'Belum ada profesi dipilih untuk dibandingkan' ?></strong>
    </div>
    <a href="<?= e(base_url('pages/compare.php')) ?>" class="btn btn-primary btn-sm"<?= count($cmp) < 2 ? ' aria-disabled="true"' : '' ?>>
      Buka Perbandingan (<?= count($cmp) ?>/2)
    </a>
  </div>

  <div class="card stack" style="gap:12px">
    <div class="field">
      <label for="cari-profesi">Cari nama profesi, bidang, atau keterampilan</label>
      <input type="search" id="cari-profesi" class="input" data-catalog-search placeholder="Contoh: dokter, IT, desain, guru, akuntan, pertanian...">
    </div>
    <div class="chip-list" role="group" aria-label="Filter tipe minat RIASEC">
      <button type="button" class="chip active" data-catalog-filter="ALL">Semua (24)</button>
      <?php foreach ($riasec as $kode => $r): ?>
        <button type="button" class="chip" data-catalog-filter="<?= e($kode) ?>"><?= e($kode) ?> - <?= e($r['indonesia']) ?></button>
      <?php endforeach; ?>
    </div>
  </div>

  <div id="catalog-empty" class="card" hidden>
    <p class="muted">Tidak ada profesi yang cocok dengan kata kunci atau filter tersebut. Coba ubah kata kunci pencarian.</p>
  </div>

  <div class="grid-3">
    <?php foreach ($profesiList as $p):
      $utama = $riasec[$p['tipe'][0]];
      $isCmp = in_array($p['id'], $cmp, true);
      $isSeen = in_array($p['id'], $seen, true);
      $searchBlob = $p['nama'] . ' ' . $p['bidang'] . ' ' . $p['ringkasan'] . ' ' . implode(' ', $p['keterampilan']);
    ?>
      <article class="card catalog-card"
        style="border-left:3px solid <?= e($utama['warna']) ?>"
        data-catalog-item
        data-types="<?= e(implode(',', $p['tipe'])) ?>"
        data-search-text="<?= e($searchBlob) ?>">
        <div class="stack" style="gap:6px">
          <div class="row between small">
            <span class="muted"><?= e($p['bidang']) ?></span>
            <?php if ($isSeen): ?><span class="text-ok">Sudah dilihat</span><?php endif; ?>
          </div>
          <h3 style="margin:0">
            <a href="<?= e(base_url('pages/career_detail.php?id=' . urlencode($p['id']))) ?>" style="color:var(--text)"><?= e($p['nama']) ?></a>
          </h3>
          <p class="small"><?= e($p['ringkasan']) ?></p>
          <div class="meta-line">
            <span>Tipe: <strong><?= e(implode(' / ', $p['tipe'])) ?></strong></span>
            <?php if ($tes): ?>
              <span>- <?= e(label_kecocokan($p['afinitas'])) ?></span>
            <?php endif; ?>
          </div>
        </div>

        <div class="row between" style="margin-top:4px">
          <a href="<?= e(base_url('pages/career_detail.php?id=' . urlencode($p['id']))) ?>" class="btn btn-primary btn-sm">Lihat Detail</a>
          <form method="post" style="margin:0">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="toggle_banding">
            <input type="hidden" name="id_profesi" value="<?= e($p['id']) ?>">
            <button type="submit" class="btn btn-sm"><?= $isCmp ? 'Batal Banding' : 'Bandingkan' ?></button>
          </form>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</div>

<?php render_footer('explore'); ?>
