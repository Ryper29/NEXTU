<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/scoring.php';
require_once __DIR__ . '/../data/holland_items.php';

$user = require_siswa();
$idPengguna = (int)$user['id_pengguna'];
$instrumen = data_holland();
$butir = $instrumen['butir'];
$totalButir = count($butir);

$stmt = db()->prepare('SELECT * FROM hasil_tes_holland WHERE id_pengguna = ?');
$stmt->execute([$idPengguna]);
$existing = $stmt->fetch() ?: null;

$jawabanLama = json_decode_arr($existing['jawaban_json'] ?? null);
$refKuat = $existing['refleksi_keunggulan'] ?? '';
$refBangga = $existing['refleksi_pencapaian'] ?? '';
$refKembang = $existing['refleksi_pengembangan'] ?? '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Sesi formulir kedaluwarsa. Silakan ulangi kembali.';
    } else {
        $jawaban = [];
        $belumDiisi = [];
        foreach ($butir as $idx => $_) {
            $v = (int)($_POST['h_' . $idx] ?? 0);
            if ($v < $instrumen['skor_min_per_butir'] || $v > $instrumen['skor_maks_per_butir']) {
                $belumDiisi[] = $idx + 1;
            }
            $jawaban[$idx] = $v;
        }

        $refKuat = trim((string)($_POST['refleksi_keunggulan'] ?? ''));
        $refBangga = trim((string)($_POST['refleksi_pencapaian'] ?? ''));
        $refKembang = trim((string)($_POST['refleksi_pengembangan'] ?? ''));

        if (!empty($belumDiisi)) {
            $error = 'Masih ada pernyataan yang belum dijawab (nomor: ' . implode(', ', array_slice($belumDiisi, 0, 8)) . (count($belumDiisi) > 8 ? ', dll.' : '') . '). Mohon lengkapi semua pernyataan ya.';
            $jawabanLama = $jawaban;
        } else {
            $hasil = hitung_skor_holland($jawaban, $instrumen);
            $ins = db()->prepare(
                'INSERT INTO hasil_tes_holland
                   (id_pengguna, versi_instrumen, jawaban_json, skor_riasec_json, kode_minat,
                    refleksi_keunggulan, refleksi_pencapaian, refleksi_pengembangan)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                   versi_instrumen = VALUES(versi_instrumen),
                   jawaban_json = VALUES(jawaban_json),
                   skor_riasec_json = VALUES(skor_riasec_json),
                   kode_minat = VALUES(kode_minat),
                   refleksi_keunggulan = VALUES(refleksi_keunggulan),
                   refleksi_pencapaian = VALUES(refleksi_pencapaian),
                   refleksi_pengembangan = VALUES(refleksi_pengembangan)'
            );
            $ins->execute([
                $idPengguna,
                $instrumen['versi'],
                json_encode($jawaban),
                json_encode($hasil['skor']),
                $hasil['kode_minat'],
                mb_substr($refKuat, 0, 800),
                mb_substr($refBangga, 0, 800),
                mb_substr($refKembang, 0, 800),
            ]);
            set_flash('ok', 'Tes Minat Holland (RIASEC) dan refleksi diri berhasil disimpan!');
            redirect('pages/holland_result.php');
        }
    }
}

render_header('Tes Minat Holland (RIASEC)', 'holland');
?>

<div class="stack stack-lg">
  <div class="page-header" style="margin-bottom:0">
    <div>
      <h1><?= e($instrumen['judul']) ?></h1>
      <p class="page-subtitle"><?= e($instrumen['catatan_instrumen']) ?></p>
    </div>
    <a href="<?= e(base_url('pages/holland_intro.php')) ?>" class="btn btn-sm">Baca Materi Pengantar</a>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-error" role="alert"><?= e($error) ?></div>
  <?php endif; ?>

  <div class="card card-accent" style="position:sticky;top:calc(var(--topbar-h) + 8px);z-index:15">
    <div class="row between small" style="margin-bottom:6px">
      <strong>Progres Pengisian Tes</strong>
      <span class="tabular" id="holland-counter">Terjawab 0 dari <?= $totalButir ?> pernyataan</span>
    </div>
    <div class="progress-track">
      <div class="progress-fill" id="holland-bar" style="width:0%"></div>
    </div>
    <p class="small muted" style="margin-top:8px">
      Pilih keterangan yang paling sesuai dengan dirimu: <strong>Sangat Sesuai (SS)</strong>, <strong>Sesuai (S)</strong>, <strong>Kurang Sesuai (KS)</strong>, atau <strong>Tidak Sesuai (TS)</strong>.
    </p>
  </div>

  <form method="post" class="stack" id="holland-form" data-offline-form="holland" novalidate>
    <?= csrf_field() ?>

    <?php foreach ($butir as $idx => $item):
      $dipilih = isset($jawabanLama[$idx]) ? (int)$jawabanLama[$idx] : 0;
    ?>
      <div class="card">
        <div style="font-weight:600;color:var(--text)">
          <span class="tabular muted"><?= $idx + 1 ?>.</span> <?= e($item['pernyataan']) ?>
        </div>
        <div class="likert-grid" role="radiogroup" aria-label="Pernyataan tes <?= $idx + 1 ?>">
          <?php foreach ($instrumen['skala'] as $sk): ?>
            <label class="likert-opt">
              <input type="radio" name="h_<?= $idx ?>" value="<?= (int)$sk['nilai'] ?>" required<?= $dipilih === (int)$sk['nilai'] ? ' checked' : '' ?>>
              <span><?= e($sk['label']) ?> (<?= e($sk['kode']) ?>)</span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>

    <div class="card card-accent stack">
      <div>
        <h2>Lembar Refleksi Kemampuan Diri</h2>
        <p class="small muted">Lengkapi tiga pertanyaan singkat ini untuk melengkapi hasil tes minatmu (boleh diisi singkat namun jujur).</p>
      </div>
      <div class="field">
        <label for="ref-kuat">1. Apa keunggulan atau keterampilan yang paling kamu rasakan pada dirimu?</label>
        <span class="field-hint">Contoh: sabar menjelaskan pelajaran ke teman, teliti menghitung, atau cepat memahami aplikasi baru.</span>
        <textarea class="input" id="ref-kuat" name="refleksi_keunggulan" rows="3" maxlength="800" placeholder="Tuliskan keunggulan dirimu..."><?= e($refKuat) ?></textarea>
      </div>
      <div class="field">
        <label for="ref-bangga">2. Pengalaman atau pencapaian apa yang pernah membuatmu bangga?</label>
        <textarea class="input" id="ref-bangga" name="refleksi_pencapaian" rows="3" maxlength="800" placeholder="Contoh: menyelesaikan proyek kelompok, ikut lomba, atau membantu keluarga..."><?= e($refBangga) ?></textarea>
      </div>
      <div class="field">
        <label for="ref-kembang">3. Hal atau keterampilan apa yang ingin kamu kembangkan ke depan?</label>
        <textarea class="input" id="ref-kembang" name="refleksi_pengembangan" rows="3" maxlength="800" placeholder="Contoh: lebih percaya diri berbicara di depan umum..."><?= e($refKembang) ?></textarea>
      </div>
    </div>

    <div class="row between">
      <a href="<?= e(base_url('pages/holland_intro.php')) ?>" class="btn btn-ghost">Kembali ke Materi</a>
      <button type="submit" class="btn btn-primary">Simpan & Lihat Hasil Minatku</button>
    </div>
  </form>

  <details class="ref-box">
    <summary>Sumber Referensi Instrumen Tes Holland (RIASEC)</summary>
    <ul>
      <?php foreach ($instrumen['referensi'] as $ref): ?>
        <li><?= e($ref) ?></li>
      <?php endforeach; ?>
    </ul>
  </details>
</div>

<script>
(function(){
  const form = document.getElementById('holland-form');
  const counter = document.getElementById('holland-counter');
  const bar = document.getElementById('holland-bar');
  const total = <?= $totalButir ?>;
  function updateProgress() {
    const names = new Set();
    form.querySelectorAll('input[type="radio"]:checked').forEach((r) => names.add(r.name));
    const n = names.size;
    counter.textContent = 'Terjawab ' + n + ' dari ' + total + ' pernyataan';
    bar.style.width = Math.round((n / total) * 100) + '%';
  }
  form.addEventListener('change', updateProgress);
  updateProgress();
})();
</script>

<?php render_footer('holland'); ?>
