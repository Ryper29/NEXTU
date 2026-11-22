<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/scoring.php';
require_once __DIR__ . '/../data/consultation_topics.php';
require_once __DIR__ . '/../data/careers.php';
require_once __DIR__ . '/../data/majors.php';

$user = require_siswa();
$idPengguna = (int)$user['id_pengguna'];
$rapor = ambil_rapor_siswa($idPengguna);
$grupTopik = data_topik_konsultasi();
$semuaTopikValid = daftar_semua_topik_konsultasi();

$kesiapan = [
    'skrining'   => $rapor['tahap']['skrining'],
    'holland'    => $rapor['tahap']['holland'],
    'eksplorasi' => $rapor['tahap']['eksplorasi'],
    'rencana'    => $rapor['tahap']['rencana'],
];

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Sesi formulir kedaluwarsa. Silakan ulangi.';
    } else {
        $hari = trim((string)($_POST['hari_usulan'] ?? ''));
        $waktu = trim((string)($_POST['waktu_usulan'] ?? ''));
        $topikDipilih = array_values(array_intersect((array)($_POST['topik'] ?? []), $semuaTopikValid));
        $pesan = trim((string)($_POST['pesan_siswa'] ?? ''));

        if (empty($topikDipilih) && $pesan === '') {
            $error = 'Pilih minimal satu topik konsultasi atau tuliskan pesan singkat yang ingin kamu bahas bersama Guru BK.';
        } else {
            $ins = db()->prepare(
                'INSERT INTO konsultasi_bk (id_pengguna, hari_usulan, waktu_usulan, topik_json, pesan_siswa, kesiapan_bahan_json, status_konsultasi)
                 VALUES (?, ?, ?, ?, ?, ?, \'menunggu\')'
            );
            $ins->execute([
                $idPengguna,
                mb_substr($hari, 0, 30),
                mb_substr($waktu, 0, 60),
                json_encode($topikDipilih, JSON_UNESCAPED_UNICODE),
                mb_substr($pesan, 0, 1200),
                json_encode($kesiapan),
            ]);
            set_flash('ok', 'Pengajuan konsultasi terkirim ke Dashboard Guru BK! Kamu bisa memantau status dan balasannya di bawah.');
            redirect('pages/consultation.php');
        }
    }
}

$rapor = ambil_rapor_siswa($idPengguna);
$riwayat = $rapor['konsultasi'];

// Ringkasan teks siap salin untuk dibawa tatap muka / WA
$namaJurusan = array_map(fn($id) => cari_jurusan($id)['nama'] ?? $id, $rapor['jurusan']);
$profBanding = array_map(fn($id) => cari_profesi($id)['nama'] ?? $id, json_decode_arr($rapor['eksplorasi']['profesi_dibandingkan_json'] ?? null));
$teksRingkas = implode("\n", [
    'RINGKASAN NEXTU UNTUK KONSULTASI GURU BK',
    'Nama: ' . $user['nama_lengkap'] . ' (' . ($user['jenjang_kelas'] ?? '-') . ')',
    'Kode Minat Holland (RIASEC): ' . ($rapor['holland']['kode_minat'] ?? 'Belum dikerjakan'),
    'Profesi yang dibandingkan: ' . (!empty($profBanding) ? implode(', ', $profBanding) : '-'),
    'Jurusan yang dipertimbangkan: ' . (!empty($namaJurusan) ? implode(', ', $namaJurusan) : '-'),
    'Target karier: ' . ($rapor['rencana']['target_karier'] ?? '-'),
    'Target jurusan: ' . ($rapor['rencana']['pilihan_jurusan'] ?? '-'),
]);

render_header('Konsultasi dengan Guru BK', 'consultation');
?>

<div class="stack stack-lg">
  <div class="page-header" style="margin-bottom:0">
    <div>
      <h1>Konsultasi dengan Guru BK</h1>
      <p class="page-subtitle">Ajukan jadwal dan pilih topik masalah karier yang spesifik. Pengajuanmu langsung masuk ke Dashboard Guru BK secara rahasia.</p>
    </div>
    <a href="<?= e(base_url('pages/report.php')) ?>" class="btn btn-sm">Buka Rapor Karier</a>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-error" role="alert"><?= e($error) ?></div>
  <?php endif; ?>

  <div class="card stack">
    <h2>Checklist Kesiapan Bahan Konsultasi</h2>
    <p class="small muted">Kamu tetap boleh mengajukan konsultasi kapan saja meski sebagian bahan belum lengkap.</p>
    <div class="grid-2">
      <?php
      $cekItems = [
        ['Hasil Skrining Awal', $kesiapan['skrining'], 'pages/screening.php'],
        ['Hasil Tes Minat Holland (RIASEC)', $kesiapan['holland'], 'pages/holland_intro.php'],
        ['Eksplorasi & Perbandingan Profesi', $kesiapan['eksplorasi'], 'pages/explore.php'],
        ['Draf Rencana Karier', $kesiapan['rencana'], 'pages/plan.php'],
      ];
      foreach ($cekItems as $ci):
      ?>
        <div class="row between card" style="padding:12px 14px;box-shadow:none;background:var(--surface-subtle)">
          <div>
            <div style="font-weight:600;font-size:0.94rem"><?= e($ci[0]) ?></div>
            <div class="small <?= $ci[1] ? 'text-ok' : 'muted' ?>"><?= $ci[1] ? 'Sudah siap' : 'Belum diisi' ?></div>
          </div>
          <?php if (!$ci[1]): ?>
            <a href="<?= e(base_url($ci[2])) ?>" class="btn btn-sm">Isi</a>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <form method="post" class="card stack">
    <?= csrf_field() ?>
    <h2>Ajukan Jadwal & Topik Konsultasi</h2>

    <div class="grid-2">
      <div class="field">
        <label>Usulan hari</label>
        <div class="chip-list">
          <?php foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $h): ?>
            <label class="chip">
              <input type="radio" name="hari_usulan" value="<?= e($h) ?>">
              <span><?= e($h) ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="field">
        <label>Usulan waktu</label>
        <div class="chip-list">
          <?php foreach (['Jam istirahat', 'Sepulang sekolah', 'Jam pelajaran BK', 'Menyesuaikan Guru BK'] as $w): ?>
            <label class="chip">
              <input type="radio" name="waktu_usulan" value="<?= e($w) ?>">
              <span><?= e($w) ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="stack" style="gap:12px">
      <div>
        <label style="font-weight:600">Pilih topik masalah karier yang ingin dibahas (boleh lebih dari satu)</label>
        <p class="small muted">Topik dikelompokkan agar Guru BK dapat menyiapkan pendampingan yang lebih tepat sasaran.</p>
      </div>

      <?php foreach ($grupTopik as $grup): ?>
        <div class="card" style="padding:14px;box-shadow:none;background:var(--surface-subtle)">
          <div class="small text-accent" style="margin-bottom:8px"><?= e($grup['kategori']) ?></div>
          <div class="stack" style="gap:8px">
            <?php foreach ($grup['topik'] as $tp): ?>
              <label class="checkbox-row small">
                <input type="checkbox" name="topik[]" value="<?= e($tp) ?>">
                <span><?= e($tp) ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="field">
      <label for="pesan-siswa">Cerita atau pertanyaan tambahan untuk Guru BK</label>
      <textarea class="input" id="pesan-siswa" name="pesan_siswa" rows="3" maxlength="1200" placeholder="Tuliskan hal yang sedang kamu pikirkan atau ingin kamu tanyakan secara terbuka..."></textarea>
    </div>

    <div>
      <button type="submit" class="btn btn-primary">Kirim Pengajuan Konsultasi ke Guru BK</button>
    </div>
  </form>

  <div class="card stack">
    <h2>Riwayat Pengajuan & Balasan Guru BK</h2>
    <?php if (empty($riwayat)): ?>
      <p class="small muted">Belum ada pengajuan konsultasi. Gunakan formulir di atas saat kamu siap berdiskusi dengan Guru BK.</p>
    <?php else: ?>
      <?php foreach ($riwayat as $k):
        $topikArr = json_decode_arr($k['topik_json']);
        $st = $k['status_konsultasi'];
        $clsSt = $st === 'selesai' ? 'text-ok' : ($st === 'dijadwalkan' ? 'text-accent' : 'text-warn');
      ?>
        <div class="card" style="box-shadow:none;background:var(--surface-subtle)">
          <div class="row between small">
            <strong>Diajukan <?= e(format_tanggal_id($k['dibuat_pada'], true)) ?></strong>
            <span class="<?= $clsSt ?>">Status: <?= e(ucfirst($st)) ?></span>
          </div>
          <div class="small muted" style="margin-top:4px">
            Usulan jadwal: <?= e(trim(($k['hari_usulan'] ?: '-') . ', ' . ($k['waktu_usulan'] ?: '-'))) ?>
          </div>
          <?php if (!empty($topikArr)): ?>
            <ul class="small" style="margin-top:8px">
              <?php foreach ($topikArr as $t): ?><li><?= e($t) ?></li><?php endforeach; ?>
            </ul>
          <?php endif; ?>
          <?php if (!empty($k['pesan_siswa'])): ?>
            <p class="small"><strong>Pesanmu:</strong> <?= nl2br(e($k['pesan_siswa'])) ?></p>
          <?php endif; ?>
          <?php if (!empty($k['balasan_guru_bk'])): ?>
            <div class="card card-ok" style="margin-top:10px;padding:12px">
              <div class="small muted">Balasan <?= e($k['nama_guru_bk'] ?? 'Guru BK') ?>:</div>
              <p class="small" style="margin-top:4px"><?= nl2br(e($k['balasan_guru_bk'])) ?></p>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <div class="card stack">
    <h3>Ringkasan Cepat untuk Dibawa Tatap Muka</h3>
    <pre id="ringkasan-bk-box" style="margin:0;white-space:pre-wrap;font-family:inherit;font-size:0.92rem;background:var(--surface-subtle);padding:12px;border-radius:8px;border:1px solid var(--border)"><?= e($teksRingkas) ?></pre>
    <div>
      <button type="button" class="btn btn-sm" data-copy-target="ringkasan-bk-box">Salin Ringkasan</button>
    </div>
  </div>
</div>

<?php render_footer('consultation'); ?>
