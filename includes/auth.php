<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

/**
 * Mengambil data pengguna yang sedang login dari database.
 */
function current_user(): ?array
{
    static $loaded = false;
    static $user = null;

    if ($loaded) {
        return $user;
    }
    $loaded = true;

    $id = $_SESSION['id_pengguna'] ?? null;
    if (!$id) {
        return null;
    }

    $stmt = db()->prepare(
        'SELECT id_pengguna, peran, nama_lengkap, nama_pengguna, jenjang_kelas, asal_sekolah,
                persetujuan_pada, versi_persetujuan, dibuat_pada
         FROM pengguna WHERE id_pengguna = ?'
    );
    $stmt->execute([(int)$id]);
    $row = $stmt->fetch();
    if (!$row) {
        unset($_SESSION['id_pengguna'], $_SESSION['peran']);
        return null;
    }
    $user = $row;
    return $user;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_guru_bk(): bool
{
    $u = current_user();
    return $u !== null && $u['peran'] === 'guru_bk';
}

function is_siswa(): bool
{
    $u = current_user();
    return $u !== null && $u['peran'] === 'siswa';
}

/**
 * Cek apakah Informed Consent sudah disetujui (baik di session pralogin maupun di akun DB).
 */
function has_consent(): bool
{
    $u = current_user();
    if ($u !== null) {
        if ($u['peran'] === 'guru_bk') {
            return true;
        }
        return !empty($u['persetujuan_pada']);
    }
    return !empty($_SESSION['consent_disetujui_pada']);
}

function require_consent(): void
{
    if (!has_consent()) {
        set_flash('info', 'Sebelum melanjutkan, mohon baca dan setujui lembar persetujuan informasi (Informed Consent) terlebih dahulu.');
        redirect('pages/consent.php');
    }
}

function require_login(): array
{
    $u = current_user();
    if (!$u) {
        set_flash('info', 'Silakan masuk ke akun Anda terlebih dahulu.');
        redirect('pages/login.php');
    }
    return $u;
}

function require_siswa(): array
{
    $u = require_login();
    if ($u['peran'] !== 'siswa') {
        redirect('bk/dashboard.php');
    }
    if (empty($u['persetujuan_pada'])) {
        redirect('pages/consent.php');
    }
    return $u;
}

function require_guru_bk(): array
{
    $u = require_login();
    if ($u['peran'] !== 'guru_bk') {
        set_flash('error', 'Halaman ini hanya dapat diakses oleh Guru BK / Peneliti yang berwenang.');
        redirect('pages/home.php');
    }
    return $u;
}

/**
 * Login pengguna dengan verifikasi password_verify.
 */
function attempt_login(string $namaPengguna, string $kataSandi, ?string $harusPeran = null): array
{
    $stmt = db()->prepare('SELECT * FROM pengguna WHERE nama_pengguna = ? LIMIT 1');
    $stmt->execute([strtolower(trim($namaPengguna))]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($kataSandi, $user['kata_sandi_hash'])) {
        return ['ok' => false, 'pesan' => 'Nama pengguna atau kata sandi belum sesuai.'];
    }
    if ($harusPeran !== null && $user['peran'] !== $harusPeran) {
        return ['ok' => false, 'pesan' => 'Akun tersebut tidak sesuai dengan peran masuk yang dipilih.'];
    }

    session_regenerate_id(true);
    $_SESSION['id_pengguna'] = (int)$user['id_pengguna'];
    $_SESSION['peran'] = $user['peran'];

    // Jika siswa menyetujui consent sebelum login dan kolom persetujuan masih kosong, catat.
    if ($user['peran'] === 'siswa' && empty($user['persetujuan_pada']) && !empty($_SESSION['consent_disetujui_pada'])) {
        $upd = db()->prepare('UPDATE pengguna SET persetujuan_pada = ?, versi_persetujuan = ? WHERE id_pengguna = ?');
        $upd->execute([$_SESSION['consent_disetujui_pada'], '1.0', (int)$user['id_pengguna']]);
    }

    return ['ok' => true, 'user' => $user];
}

/**
 * Daftar akun siswa baru.
 */
function register_siswa(array $input): array
{
    $nama = trim((string)($input['nama_lengkap'] ?? ''));
    $username = strtolower(trim((string)($input['nama_pengguna'] ?? '')));
    $pass = (string)($input['kata_sandi'] ?? '');
    $kelas = trim((string)($input['jenjang_kelas'] ?? ''));
    $sekolah = trim((string)($input['asal_sekolah'] ?? ''));

    if (mb_strlen($nama) < 2) {
        return ['ok' => false, 'pesan' => 'Nama lengkap atau nama panggilan minimal 2 huruf.'];
    }
    if (mb_strlen($username) < 3 || !preg_match('/^[a-z0-9._@-]+$/', $username)) {
        return ['ok' => false, 'pesan' => 'Nama pengguna/email minimal 3 karakter (huruf, angka, titik, @, atau tanda hubung).'];
    }
    if (mb_strlen($pass) < 6) {
        return ['ok' => false, 'pesan' => 'Kata sandi minimal 6 karakter agar akunmu lebih aman.'];
    }
    if (!in_array($kelas, daftar_jenjang_kelas(), true)) {
        return ['ok' => false, 'pesan' => 'Pilih jenjang kelas SMP VII-IX atau SMA X-XII.'];
    }

    $cek = db()->prepare('SELECT id_pengguna FROM pengguna WHERE nama_pengguna = ? LIMIT 1');
    $cek->execute([$username]);
    if ($cek->fetch()) {
        return ['ok' => false, 'pesan' => 'Nama pengguna tersebut sudah terdaftar. Silakan gunakan nama pengguna lain atau masuk.'];
    }

    $consentTime = $_SESSION['consent_disetujui_pada'] ?? date('Y-m-d H:i:s');
    $hash = password_hash($pass, PASSWORD_BCRYPT);

    $ins = db()->prepare(
        'INSERT INTO pengguna (peran, nama_lengkap, nama_pengguna, kata_sandi_hash, jenjang_kelas, asal_sekolah, persetujuan_pada, versi_persetujuan)
         VALUES (\'siswa\', ?, ?, ?, ?, ?, ?, \'1.0\')'
    );
    $ins->execute([
        mb_substr($nama, 0, 100),
        mb_substr($username, 0, 100),
        $hash,
        $kelas,
        mb_substr($sekolah !== '' ? $sekolah : get_setting('nama_sekolah_default', ''), 0, 120),
        $consentTime,
    ]);

    $newId = (int)db()->lastInsertId();
    session_regenerate_id(true);
    $_SESSION['id_pengguna'] = $newId;
    $_SESSION['peran'] = 'siswa';

    return ['ok' => true, 'id_pengguna' => $newId];
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/**
 * Hapus seluruh data siswa (hak penghapusan data sesuai UU PDP No. 27/2022).
 * Seluruh tabel anak otomatis terhapus lewat ON DELETE CASCADE.
 */
function delete_siswa_account(int $idPengguna): void
{
    $stmt = db()->prepare('DELETE FROM pengguna WHERE id_pengguna = ? AND peran = \'siswa\'');
    $stmt->execute([$idPengguna]);
    logout_user();
}
