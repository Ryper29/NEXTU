<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';

$user = require_siswa();
$idPengguna = (int)$user['id_pengguna'];

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Sesi formulir kedaluwarsa. Silakan ulangi kembali.';
    } elseif (($_POST['aksi'] ?? '') === 'ubah_profil') {
        $nama = trim((string)($_POST['nama_lengkap'] ?? ''));
        $kelas = trim((string)($_POST['jenjang_kelas'] ?? ''));
        $sekolah = trim((string)($_POST['asal_sekolah'] ?? ''));

        if (mb_strlen($nama) < 2) {
            $error = 'Nama minimal 2 huruf.';
        } elseif (!in_array($kelas, daftar_jenjang_kelas(), true)) {
            $error = 'Pilih jenjang kelas yang valid.';
        } else {
            $upd = db()->prepare('UPDATE pengguna SET nama_lengkap = ?, jenjang_kelas = ?, asal_sekolah = ? WHERE id_pengguna = ?');
            $upd->execute([mb_substr($nama, 0, 100), $kelas, mb_substr($sekolah, 0, 120), $idPengguna]);
            set_flash('ok', 'Data profil berhasil diperbarui.');
            redirect('pages/profile.php');
        }
    } elseif (($_POST['aksi'] ?? '') === 'hapus_semua_data') {
        delete_siswa_account($idPengguna);
        set_flash('info', 'Seluruh akun dan data pribadimu telah dihapus secara permanen dari sistem NEXTU sesuai hak penghapusan data (UU PDP No. 27/2022).');
        redirect('index.php');
    }
}

render_header('Profil & Privasi Data', 'profile');
?>

<div class="stack stack-lg container-narrow" style="margin:0 auto">
  <div class="page-header" style="margin-bottom:0">
    <div>
      <h1>Profil & Privasi Data</h1>
      <p class="page-subtitle">Kelola identitas akun, tampilan tema terang/gelap, dan kendali penuh atas data pribadimu.</p>
    </div>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-error" role="alert"><?= e($error) ?></div>
  <?php endif; ?>

  <form method="post" class="card stack" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="aksi" value="ubah_profil">
    <h2>Identitas Akun</h2>

    <div class="field">
      <label for="pr-nama">Nama lengkap atau panggilan</label>
      <input class="input" id="pr-nama" name="nama_lengkap" type="text" required minlength="2" maxlength="100" value="<?= e($user['nama_lengkap']) ?>">
      <span class="field-error">Isi nama minimal 2 huruf.</span>
    </div>

    <div class="field">
      <label for="pr-user">Nama pengguna</label>
      <input class="input" id="pr-user" type="text" value="<?= e($user['nama_pengguna']) ?>" disabled>
    </div>

    <div class="grid-2">
      <div class="field">
        <label for="pr-kelas">Jenjang dan kelas</label>
        <select class="input" id="pr-kelas" name="jenjang_kelas" required>
          <?php foreach (daftar_jenjang_kelas() as $k): ?>
            <option value="<?= e($k) ?>"<?= ($user['jenjang_kelas'] === $k) ? ' selected' : '' ?>><?= e($k) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="pr-sekolah">Asal sekolah</label>
        <input class="input" id="pr-sekolah" name="asal_sekolah" type="text" maxlength="120" value="<?= e($user['asal_sekolah'] ?? '') ?>">
      </div>
    </div>

    <div>
      <button type="submit" class="btn btn-primary">Simpan Perubahan Profil</button>
    </div>
  </form>

  <div class="card stack">
    <h2>Tampilan Tema</h2>
    <div class="field">
      <label for="pilih-tema">Preferensi warna antarmuka</label>
      <select class="input" id="pilih-tema" data-theme-select>
        <option value="system">Ikuti pengaturan perangkat (Otomatis)</option>
        <option value="light">Mode Terang</option>
        <option value="dark">Mode Gelap</option>
      </select>
    </div>
  </div>

  <div class="card stack">
    <h2>Privasi & Keamanan Data (UU PDP No. 27 Tahun 2022)</h2>
    <p class="small">
      Persetujuan Informed Consent tercatat pada:
      <strong><?= e(format_tanggal_id($user['persetujuan_pada'] ?? null, true)) ?></strong>.
    </p>
    <p class="small muted">
      Seluruh hasil skrining, Tes Holland, eksplorasi karier, rencana karier, dan konsultasimu hanya dapat dilihat oleh dirimu sendiri
      dan Guru BK / Peneliti yang berwenang.
    </p>

    <hr class="divider">

    <div class="row between">
      <div>
        <strong style="color:var(--danger)">Hapus Semua Data & Akun Saya</strong>
        <p class="small muted">Tindakan ini menghapus seluruh riwayat tes, rencana karier, konsultasi, dan akunmu secara permanen.</p>
      </div>
      <form method="post" style="margin:0">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="hapus_semua_data">
        <button type="submit" class="btn btn-quiet-danger btn-sm"
          data-confirm="Apakah kamu yakin ingin menghapus akun dan seluruh data kariermu secara permanen? Tindakan ini tidak dapat dibatalkan.">
          Hapus Permanen
        </button>
      </form>
    </div>
  </div>
</div>

<?php render_footer('profile'); ?>
