<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

/**
 * Kumpulan ikon garis (stroke) bersih & konsisten.
 */
function icon_svg(string $name, int $size = 20): string
{
    $paths = [
        'home'      => '<path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V20h14V9.5"/><path d="M9.5 20v-6h5v6"/>',
        'book'      => '<path d="M4 5.5A2.5 2.5 0 016.5 3H20v15H6.5A2.5 2.5 0 004 20.5z"/><path d="M4 20.5V5.5M8 7h8"/>',
        'clipboard' => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4h6v2H9z"/><path d="M9 12l2 2 4-4M9 17h6"/>',
        'briefcase' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1.5 1.5 0 011.5-1.5h3A1.5 1.5 0 0115 5v2M3 12.5h18"/>',
        'cap'       => '<path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11.5V16c0 1.6 2.7 3 6 3s6-1.4 6-3v-4.5M22 9v6"/>',
        'calendar'  => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18"/>',
        'chat'      => '<path d="M21 11.5a8.5 8.5 0 01-12.3 7.6L4 20l1.1-4.5A8.5 8.5 0 1121 11.5z"/>',
        'file'      => '<path d="M6 3h8l5 5v13H6z"/><path d="M14 3v5h5M9 13h6M9 17h4"/>',
        'user'      => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>',
        'users'     => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><circle cx="17" cy="9" r="2.8"/><path d="M17 14c2.4 0 4.5 1.6 4.5 4.5"/>',
        'chart'     => '<path d="M4 20h16"/><rect x="6" y="11" width="3" height="7"/><rect x="11" y="7" width="3" height="11"/><rect x="16" y="4" width="3" height="14"/>',
        'printer'   => '<path d="M7 8V4h10v4"/><rect x="4" y="8" width="16" height="8" rx="2"/><path d="M7 14h10v6H7z"/>',
        'sun'       => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
        'moon'      => '<path d="M20 14.5A8 8 0 019.5 4a8 8 0 1010.5 10.5z"/>',
        'logout'    => '<path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><path d="M16 17l5-5-5-5M21 12H9"/>',
        'check'     => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
        'star'      => '<path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z"/>',
        'shield'    => '<path d="M12 3l8 3.5V12c0 5-3.4 8-8 9.5C7.4 20 4 17 4 12V6.5z"/>',
    ];
    $d = $paths[$name] ?? '';
    return '<svg viewBox="0 0 24 24" width="' . $size . '" height="' . $size . '" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
}

/**
 * Maskot Nexi SVG versi bersih & tenang (tetap ramah remaja SMP/SMA).
 */
function nexi_svg(string $mood = 'happy', int $size = 64): string
{
    $eyeR = $mood === 'wink'
        ? '<path d="M67 64Q73 58 79 64" fill="none" stroke="#0F172A" stroke-width="3.2" stroke-linecap="round"/>'
        : '<circle cx="73" cy="63" r="4.5" fill="#0F172A"/><circle cx="74.5" cy="61.5" r="1.4" fill="#FFFFFF"/>';
    $mouth = $mood === 'think'
        ? '<path d="M54 78Q60 75 66 78" fill="none" stroke="#0F172A" stroke-width="2.8" stroke-linecap="round"/>'
        : '<path d="M52 75Q60 84 68 75" fill="none" stroke="#0F172A" stroke-width="3" stroke-linecap="round"/>';

    return '<svg class="nexi-svg" viewBox="0 0 120 120" width="' . $size . '" height="' . $size . '" role="img" aria-label="Maskot Nexi">'
        . '<ellipse cx="60" cy="69" rx="34" ry="31" fill="#DBEAFE" stroke="#1E40AF" stroke-width="3"/>'
        . '<circle cx="47" cy="63" r="4.5" fill="#0F172A"/><circle cx="48.5" cy="61.5" r="1.4" fill="#FFFFFF"/>'
        . $eyeR
        . '<ellipse cx="38" cy="72" rx="4.5" ry="2.6" fill="#93C5FD" opacity="0.8"/>'
        . '<ellipse cx="82" cy="72" rx="4.5" ry="2.6" fill="#93C5FD" opacity="0.8"/>'
        . $mouth
        . '<g transform="translate(-2 -10)">'
        . '<path d="M84 18L47 31l14 5-2 11z" fill="#F59E0B" stroke="#1E40AF" stroke-width="2.5" stroke-linejoin="round"/>'
        . '<path d="M84 18L61 36" fill="none" stroke="#1E40AF" stroke-width="2" stroke-linecap="round"/>'
        . '</g></svg>';
}

/**
 * Mencetak bagian pembuka dokumen HTML + navigasi (jika login).
 */
function render_header(string $title, string $activeNav = '', bool $showNav = true): void
{
    $user = current_user();
    $isBk = $user && $user['peran'] === 'guru_bk';
    $hasNav = $showNav && $user !== null;
    $flash = get_flash();
    $base = base_url();
    ?>
<!doctype html>
<html lang="id" data-base-url="<?= e($base) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="color-scheme" content="light dark">
  <script>
    (function(){
      try {
        var s = localStorage.getItem('nextu-color-scheme');
        if (s === 'dark' || s === 'light') {
          document.querySelector('meta[name="color-scheme"]').content = s;
          document.documentElement.setAttribute('data-theme', s);
        }
      } catch (e) {}
    })();
  </script>
  <meta name="theme-color" content="#1D4ED8">
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
  <title><?= e($title) ?> - NEXTU</title>
  <link rel="manifest" href="<?= e(base_url('manifest.json')) ?>">
  <link rel="icon" type="image/svg+xml" href="<?= e(asset_url('assets/img/logo.svg')) ?>">
  <link rel="stylesheet" href="<?= e(asset_url('assets/css/app.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset_url('assets/css/print.css')) ?>" media="print">
</head>
<body>
<div class="app-shell<?= $hasNav ? '' : ' no-nav' ?>">
  <?php if ($hasNav): ?>
    <aside class="sidebar" aria-label="Navigasi utama">
      <a class="topbar-brand" href="<?= e(base_url($isBk ? 'bk/dashboard.php' : 'pages/home.php')) ?>">
        <img src="<?= e(asset_url('assets/img/logo.svg')) ?>" alt="" width="32" height="32">
        <span>NEXTU</span>
      </a>

      <nav class="sidebar-nav">
        <?php if ($isBk): ?>
          <div class="sidebar-section">Area Guru BK / Peneliti</div>
          <a href="<?= e(base_url('bk/dashboard.php')) ?>" class="<?= $activeNav === 'bk_dashboard' ? 'active' : '' ?>"><?= icon_svg('home', 19) ?><span>Dashboard BK</span></a>
          <a href="<?= e(base_url('bk/students.php')) ?>" class="<?= $activeNav === 'bk_students' ? 'active' : '' ?>"><?= icon_svg('users', 19) ?><span>Daftar Siswa & Rapor</span></a>
          <a href="<?= e(base_url('bk/consultations.php')) ?>" class="<?= $activeNav === 'bk_consultations' ? 'active' : '' ?>"><?= icon_svg('chat', 19) ?><span>Konsultasi BK</span></a>
          <a href="<?= e(base_url('bk/evaluations.php')) ?>" class="<?= $activeNav === 'bk_evaluations' ? 'active' : '' ?>"><?= icon_svg('chart', 19) ?><span>Rekap Evaluasi</span></a>
          <div class="sidebar-section">Referensi & Cetak</div>
          <a href="<?= e(base_url('pages/materials.php')) ?>" class="<?= $activeNav === 'materials' ? 'active' : '' ?>"><?= icon_svg('book', 19) ?><span>Ruang Materi & Teori</span></a>
          <a href="<?= e(base_url('pages/offline_worksheets.php')) ?>" class="<?= $activeNav === 'worksheets' ? 'active' : '' ?>"><?= icon_svg('printer', 19) ?><span>Lembar Kerja Luring</span></a>
        <?php else: ?>
          <div class="sidebar-section">Perjalanan Karier</div>
          <a href="<?= e(base_url('pages/home.php')) ?>" class="<?= $activeNav === 'home' ? 'active' : '' ?>"><?= icon_svg('home', 19) ?><span>Beranda</span></a>
          <a href="<?= e(base_url('pages/screening.php')) ?>" class="<?= $activeNav === 'screening' ? 'active' : '' ?>"><?= icon_svg('shield', 19) ?><span>Skrining Awal</span></a>
          <a href="<?= e(base_url('pages/materials.php')) ?>" class="<?= $activeNav === 'materials' ? 'active' : '' ?>"><?= icon_svg('book', 19) ?><span>Ruang Materi</span></a>
          <a href="<?= e(base_url('pages/holland_intro.php')) ?>" class="<?= $activeNav === 'holland' ? 'active' : '' ?>"><?= icon_svg('clipboard', 19) ?><span>Tes Minat & Bakat</span></a>
          <a href="<?= e(base_url('pages/explore.php')) ?>" class="<?= $activeNav === 'explore' ? 'active' : '' ?>"><?= icon_svg('briefcase', 19) ?><span>Eksplorasi Karier</span></a>
          <a href="<?= e(base_url('pages/majors.php')) ?>" class="<?= $activeNav === 'majors' ? 'active' : '' ?>"><?= icon_svg('cap', 19) ?><span>Rekomendasi Jurusan</span></a>
          <a href="<?= e(base_url('pages/plan.php')) ?>" class="<?= $activeNav === 'plan' ? 'active' : '' ?>"><?= icon_svg('calendar', 19) ?><span>Perencanaan Karier</span></a>
          <a href="<?= e(base_url('pages/consultation.php')) ?>" class="<?= $activeNav === 'consultation' ? 'active' : '' ?>"><?= icon_svg('chat', 19) ?><span>Konsultasi Guru BK</span></a>
          <div class="sidebar-section">Hasil & Penutup</div>
          <a href="<?= e(base_url('pages/report.php')) ?>" class="<?= $activeNav === 'report' ? 'active' : '' ?>"><?= icon_svg('file', 19) ?><span>Rapor Karier Terpadu</span></a>
          <a href="<?= e(base_url('pages/reflection_eval.php')) ?>" class="<?= $activeNav === 'eval' ? 'active' : '' ?>"><?= icon_svg('star', 19) ?><span>Refleksi & Nilai NEXTU</span></a>
          <a href="<?= e(base_url('pages/offline_worksheets.php')) ?>" class="<?= $activeNav === 'worksheets' ? 'active' : '' ?>"><?= icon_svg('printer', 19) ?><span>Lembar Kerja Luring</span></a>
          <a href="<?= e(base_url('pages/profile.php')) ?>" class="<?= $activeNav === 'profile' ? 'active' : '' ?>"><?= icon_svg('user', 19) ?><span>Profil & Privasi</span></a>
        <?php endif; ?>
      </nav>

      <div class="sidebar-footer">
        <div style="font-weight:600;color:var(--text)"><?= e($user['nama_lengkap']) ?></div>
        <div><?= e($isBk ? 'Guru BK / Peneliti' : ($user['jenjang_kelas'] ?? 'Siswa')) ?></div>
        <a href="<?= e(base_url('pages/logout.php')) ?>" class="btn btn-sm" style="margin-top:10px;width:100%">
          <?= icon_svg('logout', 16) ?><span>Keluar</span>
        </a>
      </div>
    </aside>
  <?php endif; ?>

  <div class="app-main">
    <div id="offline-banner" class="offline-banner" role="status" aria-live="polite"></div>

    <header class="topbar">
      <a class="topbar-brand<?= $hasNav ? ' mobile-only-brand' : '' ?>" href="<?= e(base_url($user ? ($isBk ? 'bk/dashboard.php' : 'pages/home.php') : 'index.php')) ?>">
        <img src="<?= e(asset_url('assets/img/logo.svg')) ?>" alt="" width="30" height="30">
        <span>NEXTU</span>
      </a>
      <?php if ($hasNav): ?>
        <div class="small muted" style="font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= e($title) ?></div>
      <?php endif; ?>
      <div class="topbar-actions">
        <button type="button" class="icon-btn" data-theme-toggle aria-label="Ganti tema tampilan">
          <span data-icon-dark><?= icon_svg('moon', 18) ?></span>
          <span data-icon-light style="display:none"><?= icon_svg('sun', 18) ?></span>
        </button>
        <?php if ($user): ?>
          <a href="<?= e(base_url('pages/logout.php')) ?>" class="icon-btn" aria-label="Keluar dari akun" title="Keluar">
            <?= icon_svg('logout', 18) ?>
          </a>
        <?php endif; ?>
      </div>
    </header>

    <main class="container">
      <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>" role="status">
          <?= e($flash['message']) ?>
        </div>
      <?php endif; ?>
    <?php
}

/**
 * Mencetak bagian penutup dokumen HTML + bottom navigation mobile + skrip.
 */
function render_footer(string $activeNav = '', bool $showNav = true): void
{
    $user = current_user();
    $isBk = $user && $user['peran'] === 'guru_bk';
    $hasNav = $showNav && $user !== null;
    ?>
    </main>
  </div>
</div>

<?php if ($hasNav): ?>
  <nav class="bottom-nav" aria-label="Navigasi bawah">
    <?php if ($isBk): ?>
      <a href="<?= e(base_url('bk/dashboard.php')) ?>" class="<?= $activeNav === 'bk_dashboard' ? 'active' : '' ?>"><?= icon_svg('home', 20) ?><span>Beranda</span></a>
      <a href="<?= e(base_url('bk/students.php')) ?>" class="<?= $activeNav === 'bk_students' ? 'active' : '' ?>"><?= icon_svg('users', 20) ?><span>Siswa</span></a>
      <a href="<?= e(base_url('bk/consultations.php')) ?>" class="<?= $activeNav === 'bk_consultations' ? 'active' : '' ?>"><?= icon_svg('chat', 20) ?><span>Konsul</span></a>
      <a href="<?= e(base_url('bk/evaluations.php')) ?>" class="<?= $activeNav === 'bk_evaluations' ? 'active' : '' ?>"><?= icon_svg('chart', 20) ?><span>Evaluasi</span></a>
      <a href="<?= e(base_url('pages/materials.php')) ?>" class="<?= $activeNav === 'materials' ? 'active' : '' ?>"><?= icon_svg('book', 20) ?><span>Materi</span></a>
    <?php else: ?>
      <a href="<?= e(base_url('pages/home.php')) ?>" class="<?= $activeNav === 'home' ? 'active' : '' ?>"><?= icon_svg('home', 20) ?><span>Beranda</span></a>
      <a href="<?= e(base_url('pages/holland_intro.php')) ?>" class="<?= $activeNav === 'holland' ? 'active' : '' ?>"><?= icon_svg('clipboard', 20) ?><span>Tes</span></a>
      <a href="<?= e(base_url('pages/explore.php')) ?>" class="<?= $activeNav === 'explore' ? 'active' : '' ?>"><?= icon_svg('briefcase', 20) ?><span>Karier</span></a>
      <a href="<?= e(base_url('pages/report.php')) ?>" class="<?= $activeNav === 'report' ? 'active' : '' ?>"><?= icon_svg('file', 20) ?><span>Rapor</span></a>
      <a href="<?= e(base_url('pages/profile.php')) ?>" class="<?= $activeNav === 'profile' ? 'active' : '' ?>"><?= icon_svg('user', 20) ?><span>Profil</span></a>
    <?php endif; ?>
  </nav>
<?php endif; ?>

<script src="<?= e(asset_url('assets/js/app.js')) ?>" defer></script>
<script src="<?= e(asset_url('assets/js/offline.js')) ?>" defer></script>
</body>
</html>
    <?php
}
