<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';

if (is_logged_in()) {
    redirect(is_guru_bk() ? 'bk/dashboard.php' : 'pages/home.php');
}

// Kompatibilitas tautan lama ?tab=daftar langsung dialihkan ke halaman daftar mandiri
if (($_GET['tab'] ?? '') === 'daftar') {
    redirect('pages/register.php');
}

$tab = ($_GET['tab'] ?? 'masuk') === 'guru' ? 'guru' : 'masuk';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? 'masuk_siswa';
    if (!verify_csrf()) {
        $error = 'Sesi formulir kedaluwarsa. Silakan muat ulang halaman dan coba lagi.';
    } elseif ($aksi === 'masuk_siswa') {
        $tab = 'masuk';
        $res = attempt_login((string)($_POST['nama_pengguna'] ?? ''), (string)($_POST['kata_sandi'] ?? ''), 'siswa');
        if ($res['ok']) {
            $u = $res['user'];
            if (empty($u['persetujuan_pada'])) {
                redirect('pages/consent.php');
            }
            $cekS = db()->prepare('SELECT id_skrining FROM hasil_skrining WHERE id_pengguna = ?');
            $cekS->execute([(int)$u['id_pengguna']]);
            if (!$cekS->fetch()) {
                redirect('pages/screening.php');
            }
            redirect('pages/home.php');
        }
        $error = $res['pesan'];
    } elseif ($aksi === 'masuk_guru') {
        $tab = 'guru';
        $res = attempt_login((string)($_POST['nama_pengguna'] ?? ''), (string)($_POST['kata_sandi'] ?? ''), 'guru_bk');
        if ($res['ok']) {
            redirect('bk/dashboard.php');
        }
        $error = $res['pesan'];
    }
}

render_header('Masuk ke NEXTU', '', false);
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
      <a href="<?= e(base_url('index.php')) ?>" class="icon-btn" aria-label="Kembali ke beranda pembuka" title="Kembali">
        <?= icon_svg('back', 20) ?>
      </a>
      <div class="nexi-box" style="flex:1;min-width:0">
        <?= nexi_svg('wink', 56) ?>
        <div>
          <h1 style="margin-bottom:2px;font-size:1.55rem">Masuk ke NEXTU</h1>
          <p class="small muted">Pilih peran masuk sebagai Siswa atau Guru BK.</p>
        </div>
      </div>
    </div>

    <div class="tab-grid" role="tablist" aria-label="Pilihan peran masuk" style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr))">
      <a href="<?= e(base_url('pages/login.php?tab=masuk')) ?>" class="tab-btn<?= $tab === 'masuk' ? ' active' : '' ?>">Masuk Siswa</a>
      <a href="<?= e(base_url('pages/login.php?tab=guru')) ?>" class="tab-btn<?= $tab === 'guru' ? ' active' : '' ?>">Guru BK</a>
    </div>

    <?php if ($tab === 'masuk'): ?>
      <form method="post" class="card stack" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="masuk_siswa">
        <h2>Masuk Akun Siswa</h2>
        <div class="field">
          <label for="ms-user">Nama pengguna atau email</label>
          <input class="input" id="ms-user" name="nama_pengguna" type="text" required autocomplete="username" placeholder="Contoh: rani" value="<?= e($_POST['nama_pengguna'] ?? '') ?>">
          <span class="field-error">Isi nama pengguna atau emailmu.</span>
        </div>
        <div class="field">
          <label for="ms-pass">Kata sandi</label>
          <div class="password-wrap">
            <input class="input" id="ms-pass" name="kata_sandi" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
            <button type="button" class="password-toggle" data-toggle-password="ms-pass" aria-label="Lihat kata sandi">
              <span data-eye-show><?= icon_svg('eye', 19) ?></span>
              <span data-eye-hide style="display:none"><?= icon_svg('eye-off', 19) ?></span>
            </button>
          </div>
          <span class="field-error">Isi kata sandimu.</span>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        <p class="small muted" style="text-align:center">
          Belum punya akun? <a href="<?= e(base_url('pages/register.php')) ?>">Daftar di sini</a>
        </p>
      </form>
    <?php else: ?>
      <form method="post" class="card stack" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="masuk_guru">
        <h2>Masuk Guru BK / Peneliti</h2>
        <p class="small muted">Akses khusus untuk memantau progres siswa, melihat Rapor Karier Terpadu, menanggapi jadwal konsultasi, dan merekap hasil evaluasi.</p>
        <div class="field">
          <label for="bk-user">Nama pengguna Guru BK</label>
          <input class="input" id="bk-user" name="nama_pengguna" type="text" required autocomplete="username" placeholder="Contoh: gurubk" value="<?= e($_POST['nama_pengguna'] ?? '') ?>">
          <span class="field-error">Isi nama pengguna Guru BK.</span>
        </div>
        <div class="field">
          <label for="bk-pass">Kata sandi</label>
          <div class="password-wrap">
            <input class="input" id="bk-pass" name="kata_sandi" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
            <button type="button" class="password-toggle" data-toggle-password="bk-pass" aria-label="Lihat kata sandi">
              <span data-eye-show><?= icon_svg('eye', 19) ?></span>
              <span data-eye-hide style="display:none"><?= icon_svg('eye-off', 19) ?></span>
            </button>
          </div>
          <span class="field-error">Isi kata sandi akun Guru BK.</span>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Masuk Dashboard Guru BK</button>
      </form>
    <?php endif; ?>

    <details class="ref-box">
      <summary>Informasi Akun Demo Uji Coba</summary>
      <ul>
        <li><strong>Guru BK / Peneliti</strong>: nama pengguna <strong>gurubk</strong>, kata sandi <strong>nextu123</strong></li>
        <li><strong>Siswa (progres lengkap)</strong>: nama pengguna <strong>rani</strong>, kata sandi <strong>nextu123</strong></li>
        <li><strong>Siswa (tahap awal)</strong>: nama pengguna <strong>budi</strong>, kata sandi <strong>nextu123</strong></li>
      </ul>
    </details>
  </div>
</div>

<?php render_footer('', false); ?>
