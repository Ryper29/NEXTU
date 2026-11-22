<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/scoring.php';
require_once __DIR__ . '/../data/screening_items.php';

$user = require_siswa();
$idPengguna = (int)$user['id_pengguna'];
$instrumen = data_skrining();

$stmt = db()->prepare('SELECT * FROM hasil_skrining WHERE id_pengguna = ?');
$stmt->execute([$idPengguna]);
$existing = $stmt->fetch() ?: null;

$jawabanLama = json_decode_arr($existing['jawaban_json'] ?? null);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Sesi formulir kedaluwarsa. Silakan ulangi kembali.';
    } else {
        $jawaban = [];
        $kurang = false;
        foreach ($instrumen['butir'] as $idx => $_) {
            $v = (int)($_POST['q_' . $idx] ?? 0);
            if ($v < 1 || $v > 4) {
                $kurang = true;
            }
            $jawaban[$idx] = $v;
        }

        if ($kurang) {
            $error = 'Mohon lengkapi seluruh pernyataan skrining agar pemetaan kebutuhanmu akurat.';
            $jawabanLama = $jawaban;
        } else {
            $hasil = hitung_skor_skrining($jawaban, $instrumen);
            $ins = db()->prepare(
                'INSERT INTO hasil_skrining (id_pengguna, jawaban_json, skor_area_json, area_prioritas_json, ringkasan_rekomendasi)
                 VALUES (?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                   jawaban_json = VALUES(jawaban_json),
                   skor_area_json = VALUES(skor_area_json),
                   area_prioritas_json = VALUES(area_prioritas_json),
                   ringkasan_rekomendasi = VALUES(ringkasan_rekomendasi)'
            );
            $ins->execute([
                $idPengguna,
                json_encode($jawaban),
                json_encode($hasil['skor_area']),
                json_encode($hasil['area_prioritas']),
                $hasil['ringkasan'],
            ]);
            set_flash('ok', 'Skrining awal tersimpan! Berikut rekomendasi fitur prioritas untukmu.');
            redirect('pages/screening.php?selesai=1');
        }
    }
}

$skorArea = json_decode_arr($existing['skor_area_json'] ?? null);
$prioritas = json_decode_arr($existing['area_prioritas_json'] ?? null);

render_header('Kuesioner Skrining Awal', 'screening');
?>

<div class="stack stack-lg">
  <div class="page-header" style="margin-bottom:0">
    <div>
      <h1><?= e($instrumen['judul']) ?></h1>
      <p class="page-subtitle"><?= e($instrumen['pengantar']) ?></p>
    </div>
  </div>

  <?php if ($existing): ?>
    <div class="card card-ok stack">
      <div class="row between">
        <h2 style="margin:0">Hasil Pemetaan Kebutuhan Kariermu</h2>
        <span class="small muted">Diperbarui <?= e(format_tanggal_id($existing['diperbarui_pada'] ?? $existing['selesai_pada'])) ?></span>
      </div>
      <p><?= e($existing['ringkasan_rekomendasi']) ?></p>

      <div class="grid-2">
        <?php foreach ($prioritas as $kodeArea):
          $meta = $instrumen['area'][$kodeArea] ?? null;
          if (!$meta) continue;
        ?>
          <div class="card" style="background:var(--surface-subtle);box-shadow:none">
            <div class="small text-accent">Prioritas Disarankan</div>
            <h3><?= e($meta['judul']) ?></h3>
            <p class="small"><?= e($meta['deskripsi']) ?></p>
            <a href="<?= e(base_url($meta['url'])) ?>" class="btn btn-primary btn-sm" style="margin-top:8px">Buka <?= e($meta['fitur']) ?></a>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="row">
        <a href="<?= e(base_url('pages/home.php')) ?>" class="btn">Ke Beranda</a>
        <a href="<?= e(base_url('pages/holland_intro.php')) ?>" class="btn btn-primary">Lanjut ke Materi & Tes Minat</a>
      </div>
    </div>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="alert alert-error" role="alert"><?= e($error) ?></div>
  <?php endif; ?>

  <form method="post" class="stack" data-offline-form="skrining" novalidate>
    <?= csrf_field() ?>

    <div class="card card-accent">
      <h3>Petunjuk Pengisian</h3>
      <p class="small">
        Bacalah setiap pernyataan dengan tenang, lalu pilih keterangan yang paling menggambarkan kondisimu saat ini:
        <strong>Sangat Sesuai (SS)</strong>, <strong>Sesuai (S)</strong>, <strong>Kurang Sesuai (KS)</strong>, atau <strong>Tidak Sesuai (TS)</strong>.
        Tidak ada jawaban benar atau salah.
      </p>
    </div>

    <?php foreach ($instrumen['butir'] as $idx => $item):
      $dipilih = isset($jawabanLama[$idx]) ? (int)$jawabanLama[$idx] : 0;
    ?>
      <div class="card">
        <div style="font-weight:600;color:var(--text)">
          <span class="tabular muted"><?= $idx + 1 ?>.</span> <?= e($item['pernyataan']) ?>
        </div>
        <div class="likert-grid" role="radiogroup" aria-label="Pernyataan <?= $idx + 1 ?>">
          <?php foreach ($instrumen['skala'] as $sk): ?>
            <label class="likert-opt">
              <input type="radio" name="q_<?= $idx ?>" value="<?= (int)$sk['nilai'] ?>" required<?= $dipilih === (int)$sk['nilai'] ? ' checked' : '' ?>>
              <span><?= e($sk['label']) ?> (<?= e($sk['kode']) ?>)</span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>

    <div class="row between">
      <?php if (!$existing): ?>
        <a href="<?= e(base_url('pages/home.php')) ?>" class="btn btn-ghost">Lewati ke Beranda</a>
      <?php else: ?>
        <span></span>
      <?php endif; ?>
      <button type="submit" class="btn btn-primary"><?= $existing ? 'Perbarui Hasil Skrining' : 'Simpan & Lihat Pemetaan' ?></button>
    </div>
  </form>

  <details class="ref-box">
    <summary>Sumber Referensi Kuesioner Skrining</summary>
    <ul>
      <?php foreach ($instrumen['referensi'] as $ref): ?>
        <li><?= e($ref) ?></li>
      <?php endforeach; ?>
    </ul>
  </details>
</div>

<?php render_footer('screening'); ?>
