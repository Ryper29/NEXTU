<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/scoring.php';
require_once __DIR__ . '/../data/evaluation_items.php';

$user = require_siswa();
$idPengguna = (int)$user['id_pengguna'];
$pdo = db();

$evalData = data_evaluasi();
$refleksiTanya = data_refleksi_akhir();
$modeEvaluasi = get_setting('mode_evaluasi', 'internal');
$tautanGform = trim(get_setting('tautan_gform_evaluasi', ''));

// Ambil data lama
$rStmt = $pdo->prepare('SELECT jawaban_json FROM refleksi_akhir WHERE id_pengguna = ?');
$rStmt->execute([$idPengguna]);
$refLama = json_decode_arr($rStmt->fetchColumn() ?: null);

$eStmt = $pdo->prepare('SELECT * FROM evaluasi_aplikasi WHERE id_pengguna = ?');
$eStmt->execute([$idPengguna]);
$evalLama = $eStmt->fetch() ?: null;
$skalaLama = json_decode_arr($evalLama['jawaban_skala_json'] ?? null);
$terbukaLama = json_decode_arr($evalLama['jawaban_terbuka_json'] ?? null);

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Sesi formulir kedaluwarsa. Silakan ulangi kembali.';
    } elseif (($_POST['aksi'] ?? '') === 'simpan_refleksi') {
        $jawab = [];
        for ($i = 0; $i < count($refleksiTanya); $i++) {
            $jawab[$i] = mb_substr(trim((string)($_POST['r_' . $i] ?? '')), 0, 800);
        }
        $up = $pdo->prepare(
            'INSERT INTO refleksi_akhir (id_pengguna, jawaban_json) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE jawaban_json = VALUES(jawaban_json)'
        );
        $up->execute([$idPengguna, json_encode($jawab, JSON_UNESCAPED_UNICODE)]);
        set_flash('ok', 'Refleksi akhir berhasil disimpan dan otomatis masuk ke Rapor Karier Terpadu.');
        redirect('pages/reflection_eval.php');
    } elseif (($_POST['aksi'] ?? '') === 'simpan_evaluasi') {
        $skala = [];
        $belum = [];
        for ($i = 0; $i < 18; $i++) {
            $v = (int)($_POST['e_' . $i] ?? 0);
            if ($v < 1 || $v > 4) {
                $belum[] = $i + 1;
            }
            $skala[$i] = $v;
        }
        $terbuka = [];
        for ($j = 0; $j < 4; $j++) {
            $terbuka[$j] = mb_substr(trim((string)($_POST['o_' . $j] ?? '')), 0, 800);
        }

        if (!empty($belum)) {
            $error = 'Mohon lengkapi seluruh 18 pernyataan evaluasi (belum terisi nomor: ' . implode(', ', array_slice($belum, 0, 8)) . ').';
            $skalaLama = $skala;
            $terbukaLama = $terbuka;
        } else {
            $hitung = hitung_evaluasi_individu($skala);
            $up = $pdo->prepare(
                'INSERT INTO evaluasi_aplikasi (id_pengguna, jawaban_skala_json, jawaban_terbuka_json, total_skor, persentase, kategori)
                 VALUES (?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                   jawaban_skala_json = VALUES(jawaban_skala_json),
                   jawaban_terbuka_json = VALUES(jawaban_terbuka_json),
                   total_skor = VALUES(total_skor),
                   persentase = VALUES(persentase),
                   kategori = VALUES(kategori)'
            );
            $up->execute([
                $idPengguna,
                json_encode($skala),
                json_encode($terbuka, JSON_UNESCAPED_UNICODE),
                $hitung['total_skor'],
                $hitung['persentase'],
                $hitung['kategori'],
            ]);
            set_flash('ok', 'Terima kasih! Penilaianmu terhadap aplikasi NEXTU sudah tersimpan.');
            redirect('pages/reflection_eval.php#evaluasi');
        }
    }
}

render_header('Refleksi Akhir & Evaluasi NEXTU', 'eval');
?>

<div class="stack stack-lg">
  <div class="page-header" style="margin-bottom:0">
    <div>
      <h1>Refleksi Akhir & Nilai NEXTU</h1>
      <p class="page-subtitle">Tutup perjalanan kariermu dengan menuliskan refleksi singkat dan berikan masukan untuk pengembangan aplikasi NEXTU.</p>
    </div>
    <a href="<?= e(base_url('pages/report.php')) ?>" class="btn btn-sm">Lihat Rapor Terpadu</a>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-error" role="alert"><?= e($error) ?></div>
  <?php endif; ?>

  <!-- Bagian 1: Refleksi Akhir 5 Pertanyaan (Modul Bab III.A) -->
  <form method="post" class="card stack" data-offline-form="refleksi">
    <?= csrf_field() ?>
    <input type="hidden" name="aksi" value="simpan_refleksi">
    <h2>1. Refleksi Akhir Perjalanan Karier</h2>
    <p class="small muted">Jawaban refleksi ini akan tampil di halaman Rapor Karier Terpadu sebagai pengingat langkah kecilmu ke depan.</p>

    <?php foreach ($refleksiTanya as $i => $tanya): ?>
      <div class="field">
        <label for="refl-<?= $i ?>"><?= $i + 1 ?>. <?= e($tanya) ?></label>
        <textarea class="input" id="refl-<?= $i ?>" name="r_<?= $i ?>" rows="2" maxlength="800" placeholder="Tuliskan refleksimu..."><?= e($refLama[$i] ?? '') ?></textarea>
      </div>
    <?php endforeach; ?>

    <div>
      <button type="submit" class="btn btn-primary">Simpan Refleksi Akhir</button>
    </div>
  </form>

  <!-- Bagian 2: Evaluasi Produk NEXTU (18 Butir + 4 Terbuka - TANPA Angka Bobot Skor!) -->
  <section id="evaluasi" class="stack">
    <div class="card card-accent">
      <h2>2. <?= e($evalData['judul']) ?></h2>
      <p class="small"><?= e($evalData['tujuan']) ?></p>

      <?php if ($modeEvaluasi === 'gform' && $tautanGform !== ''): ?>
        <p class="small">Guru BK / Peneliti mengarahkan pengisian Evaluasi Produk NEXTU melalui Google Form berikut:</p>
        <div style="margin-top:10px">
          <a href="<?= e($tautanGform) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Buka Google Form Evaluasi NEXTU</a>
        </div>
      <?php else: ?>
        <p class="small muted" style="margin-top:6px">
          <strong>Petunjuk pengisian:</strong> Pilih jawaban yang paling sesuai dengan pendapatmu pada setiap pernyataan:
          <strong>Sangat Setuju (SS)</strong>, <strong>Setuju (S)</strong>, <strong>Tidak Setuju (TS)</strong>, atau <strong>Sangat Tidak Setuju (STS)</strong>.
        </p>
      <?php endif; ?>
    </div>

    <?php if ($modeEvaluasi !== 'gform' || $tautanGform === ''): ?>
      <?php if ($evalLama): ?>
        <div class="card card-ok">
          <h3>Penilaianmu Sudah Tercatat</h3>
          <p class="small">
            Terima kasih telah mengisi evaluasi aplikasi NEXTU pada <?= e(format_tanggal_id($evalLama['diperbarui_pada'] ?? $evalLama['dikirim_pada'], true)) ?>.
            Jawabanmu otomatis direkap pada Dashboard Guru BK / Peneliti untuk menyempurnakan aplikasi ini. Kamu tetap bisa memperbarui jawabanmu di bawah bila diperlukan.
          </p>
        </div>
      <?php endif; ?>

      <form method="post" class="stack">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="simpan_evaluasi">

        <?php
        $nomor = 0;
        foreach ($evalData['aspek'] as $aspek):
        ?>
          <div class="card stack">
            <h3><?= e($aspek['judul']) ?></h3>
            <?php foreach ($aspek['pernyataan'] as $teks):
              $idx = $nomor;
              $nomor++;
              $dipilih = isset($skalaLama[$idx]) ? (int)$skalaLama[$idx] : 0;
            ?>
              <div style="padding-top:8px;border-top:1px solid var(--border)">
                <div style="font-weight:500"><span class="tabular muted"><?= $nomor ?>.</span> <?= e($teks) ?></div>
                <div class="likert-grid" role="radiogroup" aria-label="Evaluasi pernyataan <?= $nomor ?>">
                  <?php foreach ($evalData['skala'] as $sk): ?>
                    <label class="likert-opt">
                      <input type="radio" name="e_<?= $idx ?>" value="<?= (int)$sk['nilai'] ?>" required<?= $dipilih === (int)$sk['nilai'] ? ' checked' : '' ?>>
                      <span><?= e($sk['label']) ?> (<?= e($sk['kode']) ?>)</span>
                    </label>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>

        <div class="card stack">
          <h3>Pertanyaan Terbuka (Masukan dan Saran)</h3>
          <?php foreach ($evalData['pertanyaan_terbuka'] as $j => $tanya): ?>
            <div class="field">
              <label for="open-<?= $j ?>"><?= $j + 1 ?>. <?= e($tanya) ?></label>
              <textarea class="input" id="open-<?= $j ?>" name="o_<?= $j ?>" rows="2" maxlength="800" placeholder="Tuliskan pendapat atau saranmu..."><?= e($terbukaLama[$j] ?? '') ?></textarea>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="row between">
          <a href="<?= e(base_url('pages/home.php')) ?>" class="btn btn-ghost">Kembali ke Beranda</a>
          <button type="submit" class="btn btn-primary"><?= $evalLama ? 'Perbarui Penilaian NEXTU' : 'Kirim Penilaian NEXTU' ?></button>
        </div>
      </form>
    <?php endif; ?>

    <div class="ref-box">
      <strong>Referensi Instrumen Evaluasi:</strong> <?= e($evalData['referensi']) ?>
    </div>
  </section>
</div>

<?php render_footer('eval'); ?>
