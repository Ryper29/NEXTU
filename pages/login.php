<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/layout.php';

if (is_logged_in()) {
    redirect(is_guru_bk() ? 'bk/dashboard.php' : 'pages/home.php');
}

$tab = $_GET['tab'] ?? 'masuk';
if (!in_array($tab, ['masuk', 'daftar', 'guru'], true)) {
    $tab = 'masuk';
}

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
    } elseif ($aksi === 'daftar_siswa') {
        $tab = 'daftar';
        if (empty($_POST['setuju_consent'])) {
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
    } elseif ($aksi === 'masuk_guru') {
        $tab = 'guru';
        $res = attempt_login((string)($_POST['nama_pengguna'] ?? ''), (string)($_POST['kata_sandi'] ?? ''), 'guru_bk');
        if ($res['ok']) {
            redirect('bk/dashboard.php');
        }
        $error = $res['pesan'];
    }
}

render_header($tab === 'daftar' ? 'Daftar Akun Siswa' : 'Masuk ke NEXTU', '', false);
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
    <div class="nexi-box">
      <?= nexi_svg('wink', 64) ?>
      <div>
        <h1 style="margin-bottom:2px">Akses Akun NEXTU</h1>
        <p class="small muted">Pilih peran masuk sebagai Siswa atau Guru BK / Peneliti.</p>
      </div>
    </div>

    <div class="tab-grid" role="tablist" aria-label="Pilihan peran akun" style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr))">
      <a href="<?= e(base_url('pages/login.php?tab=masuk')) ?>" class="tab-btn<?= ($tab === 'masuk' || $tab === 'daftar') ? ' active' : '' ?>">Masuk Siswa</a>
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
          <input class="input" id="ms-pass" name="kata_sandi" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
          <span class="field-error">Isi kata sandimu.</span>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        <p class="small muted" style="text-align:center">
          Belum punya akun? <a href="<?= e(base_url('pages/login.php?tab=daftar')) ?>">Daftar sekarang</a>
        </p>
      </form>

    <?php elseif ($tab === 'daftar'): ?>
      <form method="post" class="card stack" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="daftar_siswa">
        <h2>Daftar Akun Siswa Baru</h2>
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
          <input class="input" id="df-pass" name="kata_sandi" type="password" required minlength="6" autocomplete="new-password" placeholder="Buat kata sandi">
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
          Sudah punya akun? <a href="<?= e(base_url('pages/login.php?tab=masuk')) ?>">Masuk di sini</a>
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
          <input class="input" id="bk-pass" name="kata_sandi" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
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
