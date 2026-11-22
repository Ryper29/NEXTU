<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';

if (is_logged_in()) {
    redirect(is_guru_bk() ? 'bk/dashboard.php' : 'pages/home.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Sesi formulir kedaluwarsa. Silakan muat ulang halaman dan coba lagi.';
    } elseif (empty($_POST['setuju_consent'])) {
        $error = 'Centang persetujuan informasi (Informed Consent) terlebih dahulu sebelum mendaftar.';
    } else {
        $_SESSION['consent_disetujui_pada'] = date('Y-m-d H:i:s');
        $res = register_siswa($_POST);
        if ($res['ok']) {
            set_flash('ok', 'Akun siswa berhasil dibuat! Mari mulai dengan Kuesioner Skrining Awal.');
            redirect('pages/screening.php');
        }
        $error = $res['pesan'];
    }
}

render_header('Buat Akun Siswa', '', false);
?>

<?php if ($error): ?>
  <div class="toast-stack" id="toast-stack" aria-live="assertive">
    <div class="toast-item toast-error" role="alert" data-auto-dismiss="5000">
      <div class="toast-body"><?= e($error) ?></div>
      <button type="button" class="toast-close" data-toast-close aria-label="Tutup notifikasi"><?= icon_svg('close', 16) ?></button>
    </div>
  </div>
<?php endif; ?>

<div class="auth-wrap">
  <div class="stack">
    <div class="auth-top">
      <a href="<?= e(base_url('pages/login.php')) ?>" class="icon-btn" aria-label="Kembali ke halaman masuk" title="Kembali">
        <?= icon_svg('back', 20) ?>
      </a>
      <div class="nexi-box" style="flex:1;min-width:0">
        <?= nexi_svg('happy', 56) ?>
        <div>
          <h1 style="margin-bottom:2px;font-size:1.55rem">Buat Akun Siswa</h1>
          <p class="small muted">Lengkapi data singkat untuk mulai menjelajahi NEXTU.</p>
        </div>
      </div>
    </div>

    <form method="post" class="card stack" novalidate>
      <?= csrf_field() ?>

      <div class="field">
        <label for="df-nama">Nama lengkap atau panggilan</label>
        <input class="input" id="df-nama" name="nama_lengkap" type="text" required minlength="2" maxlength="100" placeholder="Contoh: Rani Pratama" value="<?= e($_POST['nama_lengkap'] ?? '') ?>">
        <span class="field-error">Isi nama minimal 2 huruf.</span>
      </div>

      <div class="field">
        <label for="df-kelas">Jenjang dan kelas</label>
        <select class="input" id="df-kelas" name="jenjang_kelas" required>
          <?php foreach (daftar_jenjang_kelas() as $k): ?>
            <option value="<?= e($k) ?>"<?= (($_POST['jenjang_kelas'] ?? 'SMA Kelas X') === $k) ? ' selected' : '' ?>><?= e($k) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="field">
        <label for="df-sekolah">Asal sekolah (opsional)</label>
        <input class="input" id="df-sekolah" name="asal_sekolah" type="text" maxlength="120" placeholder="Contoh: SMA Negeri 1 Bandar Lampung" value="<?= e($_POST['asal_sekolah'] ?? '') ?>">
      </div>

      <div class="field">
        <label for="df-user">Nama pengguna (untuk login)</label>
        <span class="field-hint">Huruf kecil, angka, titik, atau email. Tanpa spasi.</span>
        <input class="input" id="df-user" name="nama_pengguna" type="text" required minlength="3" maxlength="100" pattern="[a-zA-Z0-9._@-]{3,100}" autocomplete="username" placeholder="Contoh: rani.xi" value="<?= e($_POST['nama_pengguna'] ?? '') ?>">
        <span class="field-error">Gunakan minimal 3 karakter tanpa spasi.</span>
      </div>

      <div class="field">
        <label for="df-pass">Kata sandi</label>
        <span class="field-hint">Minimal 6 karakter.</span>
        <div class="password-wrap">
          <input class="input" id="df-pass" name="kata_sandi" type="password" required minlength="6" autocomplete="new-password" placeholder="Buat kata sandi">
          <button type="button" class="password-toggle" data-toggle-password="df-pass" aria-label="Lihat kata sandi">
            <span data-eye-show><?= icon_svg('eye', 19) ?></span>
            <span data-eye-hide style="display:none"><?= icon_svg('eye-off', 19) ?></span>
          </button>
        </div>
        <span class="field-error">Kata sandi minimal 6 karakter.</span>
      </div>

      <div class="ref-box stack" style="gap:8px">
        <details>
          <summary>Ringkasan Persetujuan Informasi (Informed Consent - UU PDP No. 27/2022)</summary>
          <ul class="small" style="margin-top:8px">
            <li>NEXTU adalah media pendukung layanan BK karier, <strong>bukan diagnosis psikologis</strong> dan tidak menggantikan Guru BK.</li>
            <li>Pengisian bersifat sukarela; hasilmu hanya dapat dilihat oleh <strong>dirimu sendiri</strong> dan <strong>Guru BK / Peneliti</strong> yang berwenang.</li>
            <li>Kamu berhak meninjau, mencetak, atau <strong>menghapus seluruh datamu kapan saja</strong> di menu Profil & Privasi.</li>
          </ul>
          <p class="small" style="margin-top:6px"><a href="<?= e(base_url('pages/consent.php')) ?>" target="_blank" rel="noopener">Baca naskah Informed Consent lengkap</a></p>
        </details>
        <div class="field" style="gap:4px">
          <label class="checkbox-row small">
            <input type="checkbox" name="setuju_consent" value="1" required<?= !empty($_POST['setuju_consent']) ? ' checked' : '' ?>>
            <span>Saya memahami tujuan, kerahasiaan, dan hak privasi data pada NEXTU serta bersedia mengikuti kegiatan secara sukarela.</span>
          </label>
          <span class="field-error">Centang persetujuan informasi terlebih dahulu.</span>
        </div>
      </div>

      <button type="submit" class="btn btn-primary btn-block">Daftar dan Mulai</button>
      <p class="small muted" style="text-align:center">
        Sudah punya akun? <a href="<?= e(base_url('pages/login.php')) ?>">Masuk di sini</a>
      </p>
    </form>
  </div>
</div>

<?php render_footer('', false); ?>
