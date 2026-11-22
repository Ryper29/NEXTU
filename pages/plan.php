<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../data/theories_materials.php';
require_once __DIR__ . '/../data/careers.php';
require_once __DIR__ . '/../data/majors.php';

$user = require_siswa();
$idPengguna = (int)$user['id_pengguna'];
$pdo = db();

$stmt = $pdo->prepare('SELECT * FROM rencana_karier WHERE id_pengguna = ?');
$stmt->execute([$idPengguna]);
$plan = $stmt->fetch() ?: [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $fokus = trim((string)($_POST['fokus_belajar'] ?? ''));
    $jurusan = trim((string)($_POST['pilihan_jurusan'] ?? ''));
    $cita = trim((string)($_POST['target_karier'] ?? ''));
    $alasan = trim((string)($_POST['alasan_pilihan'] ?? ''));
    $langkahRaw = (array)($_POST['langkah'] ?? []);
    $langkah = array_values(array_filter(array_map('trim', $langkahRaw), fn($s) => $s !== ''));
    if (empty($langkah)) {
        $langkah = [''];
    }
    $waktu = trim((string)($_POST['waktu_pelaksanaan'] ?? '1 bulan'));
    $skill = trim((string)($_POST['keterampilan_dikembangkan'] ?? ''));
    $bantuan = trim((string)($_POST['sumber_bantuan'] ?? ''));
    $hambatan = trim((string)($_POST['hambatan'] ?? ''));
    $solusi = trim((string)($_POST['cara_mengatasi'] ?? ''));
    $tinjau = trim((string)($_POST['jadwal_tinjau_ulang'] ?? 'Tiap bulan'));
    $islami = trim((string)($_POST['komitmen_nilai_islami'] ?? ''));

    $up = $pdo->prepare(
        'INSERT INTO rencana_karier
           (id_pengguna, fokus_belajar, pilihan_jurusan, target_karier, alasan_pilihan,
            langkah_konkret_json, waktu_pelaksanaan, keterampilan_dikembangkan, sumber_bantuan,
            hambatan, cara_mengatasi, jadwal_tinjau_ulang, komitmen_nilai_islami)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE
           fokus_belajar = VALUES(fokus_belajar),
           pilihan_jurusan = VALUES(pilihan_jurusan),
           target_karier = VALUES(target_karier),
           alasan_pilihan = VALUES(alasan_pilihan),
           langkah_konkret_json = VALUES(langkah_konkret_json),
           waktu_pelaksanaan = VALUES(waktu_pelaksanaan),
           keterampilan_dikembangkan = VALUES(keterampilan_dikembangkan),
           sumber_bantuan = VALUES(sumber_bantuan),
           hambatan = VALUES(hambatan),
           cara_mengatasi = VALUES(cara_mengatasi),
           jadwal_tinjau_ulang = VALUES(jadwal_tinjau_ulang),
           komitmen_nilai_islami = VALUES(komitmen_nilai_islami)'
    );
    $up->execute([
        $idPengguna,
        mb_substr($fokus, 0, 800),
        mb_substr($jurusan, 0, 160),
        mb_substr($cita, 0, 160),
        mb_substr($alasan, 0, 800),
        json_encode($langkah, JSON_UNESCAPED_UNICODE),
        mb_substr($waktu, 0, 60),
        mb_substr($skill, 0, 255),
        mb_substr($bantuan, 0, 255),
        mb_substr($hambatan, 0, 800),
        mb_substr($solusi, 0, 800),
        mb_substr($tinjau, 0, 60),
        mb_substr($islami, 0, 255),
    ]);
    set_flash('ok', 'Rencana Karier Saya berhasil disimpan! Kamu dapat membawanya saat Konsultasi Guru BK.');
    redirect('pages/plan.php');
}

// Saran cepat dari jurusan tersimpan & profesi dilihat
$jStmt = $pdo->prepare('SELECT kode_jurusan FROM jurusan_tersimpan WHERE id_pengguna = ?');
$jStmt->execute([$idPengguna]);
$savedMajors = array_values(array_filter(array_map('cari_jurusan', array_column($jStmt->fetchAll(), 'kode_jurusan'))));

$eStmt = $pdo->prepare('SELECT profesi_dilihat_json FROM eksplorasi_karier WHERE id_pengguna = ?');
$eStmt->execute([$idPengguna]);
$seenCareers = array_values(array_filter(array_map('cari_profesi', json_decode_arr($eStmt->fetchColumn() ?: null))));

$langkahList = json_decode_arr($plan['langkah_konkret_json'] ?? null);
if (empty($langkahList)) {
    $langkahList = [''];
}
$nilaiIslam = data_nilai_keislaman();

render_header('Perencanaan Karier', 'plan');
?>

<div class="stack stack-lg">
  <div class="page-header" style="margin-bottom:0">
    <div>
      <h1>Rencana Karier Saya</h1>
      <p class="page-subtitle">Susun tujuan pendidikan, langkah konkret bertahap, serta strategi mengatasi hambatan (mengacu pada SCCT dan nilai keislaman BKPI).</p>
    </div>
    <a href="<?= e(base_url('pages/materials.php?topik=rencanakan_langkah')) ?>" class="btn btn-sm">Materi Perencanaan</a>
  </div>

  <form method="post" class="stack" data-offline-form="rencana">
    <?= csrf_field() ?>

    <div class="card stack">
      <h2>1. Tujuan Pendidikan & Karier</h2>
      <div class="field">
        <label for="fokus-belajar">Fokus belajar saat ini (SMP / SMA)</label>
        <span class="field-hint">Contoh: menjaga nilai mata pelajaran pilihan, mengikuti ekstrakurikuler yang relevan, atau menyiapkan portofolio.</span>
        <textarea class="input" id="fokus-belajar" name="fokus_belajar" rows="2" maxlength="800" placeholder="Tuliskan fokus belajarmu..."><?= e($plan['fokus_belajar'] ?? '') ?></textarea>
      </div>

      <div class="field">
        <label for="pilihan-jurusan">Pilihan sekolah lanjutan, perguruan tinggi, atau jurusan</label>
        <?php if (!empty($savedMajors)): ?>
          <div class="chip-list" style="margin-bottom:6px">
            <?php foreach ($savedMajors as $m): ?>
              <button type="button" class="chip" onclick="document.getElementById('pilihan-jurusan').value=this.textContent"><?= e($m['nama']) ?></button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <input class="input" id="pilihan-jurusan" name="pilihan_jurusan" type="text" maxlength="160" placeholder="Contoh: SMA IPA / SMK RPL / S1 BKPI" value="<?= e($plan['pilihan_jurusan'] ?? '') ?>">
      </div>

      <div class="field">
        <label for="target-karier">Profesi atau cita-cita yang ingin dicapai</label>
        <?php if (!empty($seenCareers)): ?>
          <div class="chip-list" style="margin-bottom:6px">
            <?php foreach (array_slice($seenCareers, 0, 6) as $c): ?>
              <button type="button" class="chip" onclick="document.getElementById('target-karier').value=this.textContent"><?= e($c['nama']) ?></button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <input class="input" id="target-karier" name="target_karier" type="text" maxlength="160" placeholder="Contoh: Guru BK / Pengembang Perangkat Lunak" value="<?= e($plan['target_karier'] ?? '') ?>">
      </div>

      <div class="field">
        <label for="alasan-pilihan">Alasan memilih tujuan ini</label>
        <textarea class="input" id="alasan-pilihan" name="alasan_pilihan" rows="2" maxlength="800" placeholder="Mengapa tujuan ini penting dan bermakna bagimu?"><?= e($plan['alasan_pilihan'] ?? '') ?></textarea>
      </div>
    </div>

    <div class="card stack">
      <h2>2. Langkah Konkret & Target Waktu</h2>
      <div class="stack" id="langkah-container" style="gap:8px">
        <?php foreach ($langkahList as $i => $teksLangkah): ?>
          <div class="step-row">
            <input type="text" name="langkah[]" class="input" maxlength="180"
              placeholder="<?= $i === 0 ? 'Langkah pertama (bisa dilakukan 7 hari ke depan)' : 'Langkah berikutnya' ?>"
              value="<?= e($teksLangkah) ?>">
            <?php if (count($langkahList) > 1): ?>
              <button type="button" class="btn btn-quiet-danger btn-sm" data-remove-step>Hapus</button>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
      <div>
        <button type="button" class="btn btn-sm" data-add-step>+ Tambah Langkah</button>
      </div>

      <div class="grid-2">
        <div class="field">
          <label for="waktu-pelaksanaan">Target waktu pelaksanaan</label>
          <select class="input" id="waktu-pelaksanaan" name="waktu_pelaksanaan">
            <?php foreach (['1 minggu', '1 bulan', '3 bulan', '1 semester', '1 tahun'] as $w): ?>
              <option value="<?= e($w) ?>"<?= (($plan['waktu_pelaksanaan'] ?? '1 bulan') === $w) ? ' selected' : '' ?>><?= e($w) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label for="jadwal-tinjau">Jadwal tinjau ulang rencana</label>
          <select class="input" id="jadwal-tinjau" name="jadwal_tinjau_ulang">
            <?php foreach (['Tiap 2 minggu', 'Tiap bulan', 'Tiap semester'] as $t): ?>
              <option value="<?= e($t) ?>"<?= (($plan['jadwal_tinjau_ulang'] ?? 'Tiap bulan') === $t) ? ' selected' : '' ?>><?= e($t) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="grid-2">
        <div class="field">
          <label for="keterampilan-kembang">Keterampilan yang perlu dikembangkan</label>
          <input class="input" id="keterampilan-kembang" name="keterampilan_dikembangkan" type="text" maxlength="255" placeholder="Contoh: komunikasi, matematika, desain grafis" value="<?= e($plan['keterampilan_dikembangkan'] ?? '') ?>">
        </div>
        <div class="field">
          <label for="sumber-bantuan">Sumber bantuan & dukungan</label>
          <input class="input" id="sumber-bantuan" name="sumber_bantuan" type="text" maxlength="255" placeholder="Contoh: Guru BK, orang tua, wali kelas, kakak kelas" value="<?= e($plan['sumber_bantuan'] ?? '') ?>">
        </div>
      </div>
    </div>

    <div class="card stack">
      <h2>3. Antisipasi Hambatan & Solusi (Pendekatan SCCT)</h2>
      <div class="grid-2">
        <div class="field">
          <label for="hambatan">Hambatan yang mungkin dihadapi</label>
          <textarea class="input" id="hambatan" name="hambatan" rows="2" maxlength="800" placeholder="Contoh: biaya kuliah, rasa kurang percaya diri, atau beda pendapat dengan keluarga"><?= e($plan['hambatan'] ?? '') ?></textarea>
        </div>
        <div class="field">
          <label for="cara-mengatasi">Strategi untuk mengatasinya</label>
          <textarea class="input" id="cara-mengatasi" name="cara_mengatasi" rows="2" maxlength="800" placeholder="Contoh: mencari info beasiswa KIP Kuliah, latihan rutin, diskusi bersama Guru BK"><?= e($plan['cara_mengatasi'] ?? '') ?></textarea>
        </div>
      </div>
    </div>

    <div class="card card-ok stack">
      <h2>4. Penguatan Nilai Keislaman dalam BKPI</h2>
      <p class="small">
        Nilai keislaman hadir untuk menguatkan proses refleksi dan tanggung jawabmu, bukan untuk menghakimi cita-cita atau kemampuanmu:
      </p>
      <div class="grid-2 small">
        <?php foreach ($nilaiIslam as $ni): ?>
          <div><strong><?= e($ni['nilai']) ?>:</strong> <?= e($ni['penjelasan']) ?></div>
        <?php endforeach; ?>
      </div>
      <div class="field" style="margin-top:6px">
        <label for="komitmen-islami">Catatan komitmen pribadiku (opsional)</label>
        <input class="input" id="komitmen-islami" name="komitmen_nilai_islami" type="text" maxlength="255"
          placeholder="Contoh: Berikhtiar belajar rutin, bermusyawarah dengan orang tua, dan bertawakal."
          value="<?= e($plan['komitmen_nilai_islami'] ?? '') ?>">
      </div>
    </div>

    <div class="row between">
      <button type="submit" class="btn btn-primary">Simpan Rencana Karier</button>
      <a href="<?= e(base_url('pages/consultation.php')) ?>" class="btn">Lanjut ke Konsultasi Guru BK</a>
    </div>
  </form>
</div>

<?php render_footer('plan'); ?>
