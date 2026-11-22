<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

/**
 * Kumpulan ikon garis (stroke) tegas & ramah remaja.
 */
function icon_svg(string $name, int $size = 20): string
{
    $paths = [
        'home'      => '<path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V20h14V9.5"/><path d="M9.5 20v-6h5v6"/>',
        'book'      => '<path d="M4 5.5A2.5 2.5 0 016.5 3H20v15H6.5A2.5 2.5 0 004 20.5z"/><path d="M4 20.5V5.5M8 7h8"/>',
        'clipboard' => '<rect x="5" y="4" width="14" height="17" rx="3"/><path d="M9 4.5h6v2H9z"/><path d="M9 12l2 2 4-4M9 17h6"/>',
        'briefcase' => '<rect x="3" y="7" width="18" height="13" rx="3"/><path d="M9 7V5.5A1.5 1.5 0 0110.5 4h3A1.5 1.5 0 0115 5.5V7M3 13h18"/>',
        'cap'       => '<path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11.5V16c0 1.5 2.7 3 6 3s6-1.5 6-3v-4.5M22 9v6"/>',
        'calendar'  => '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/><circle cx="12" cy="15.5" r="2"/>',
        'chat'      => '<path d="M21 12a8 8 0 01-11.6 7.1L4 20l1-4.6A8 8 0 1121 12z"/><path d="M8.5 12h.01M12 12h.01M15.5 12h.01"/>',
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
        'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'back'      => '<path d="M15 6l-6 6 6 6"/>',
        'eye'       => '<path d="M2 12s3.8-6.5 10-6.5S22 12 22 12s-3.8 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'eye-off'   => '<path d="M3 3l18 18"/><path d="M10.6 10.6A3 3 0 0013.4 13.4"/><path d="M9.9 5.6A10.7 10.7 0 0112 5.5c6.2 0 10 6.5 10 6.5a18 18 0 01-3.2 3.9"/><path d="M6.2 6.2A17.7 17.7 0 002 12s3.8 6.5 10 6.5c1.5 0 2.9-.3 4.2-.9"/>',
        'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close'     => '<path d="M6 6l12 12M18 6L6 18"/>',
    ];
    $d = $paths[$name] ?? '';
    return '<svg viewBox="0 0 24 24" width="' . $size . '" height="' . $size . '" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
}

/**
 * Maskot Nexi SVG utuh (persis karakter di NEXTU.html milik Eka).
 */
function nexi_svg(string $mood = 'happy', int $size = 84): string
{
    $up = $mood === 'cheer';
    $arms = $up
        ? '<path d="M24 66Q8 58 12 38M96 66Q112 58 108 38"/>'
        : '<path d="M23 74Q9 78 12 90M97 74Q111 78 108 90"/>';
    $eyeL = '<circle cx="46" cy="64" r="5.5" fill="#14264D"/><circle cx="48" cy="62" r="1.8" fill="#FFFFFF"/>';
    $eyeR = $mood === 'wink'
        ? '<path d="M67 65Q74 58 81 65" fill="none" stroke="#14264D" stroke-width="4" stroke-linecap="round"/>'
        : '<circle cx="74" cy="64" r="5.5" fill="#14264D"/><circle cx="76" cy="62" r="1.8" fill="#FFFFFF"/>';
    $mouth = $mood === 'think'
        ? '<path d="M54 82Q60 78 66 82" fill="none" stroke="#14264D" stroke-width="3.5" stroke-linecap="round"/>'
        : '<path d="M51 76Q60 91 69 76Z" fill="#14264D" stroke="#14264D" stroke-width="3" stroke-linejoin="round"/><path d="M56 84Q60 89 64 84Q60 81 56 84Z" fill="#FF8FB1"/>';

    return '<svg class="nexi-svg bob" viewBox="0 0 120 120" width="' . $size . '" height="' . $size . '" role="img" aria-label="Maskot Nexi">'
        . '<ellipse cx="60" cy="112" rx="26" ry="4" fill="#14264D" opacity=".14"/>'
        . '<g stroke="#14264D" stroke-width="7" stroke-linecap="round" fill="none">' . $arms . '</g>'
        . '<ellipse cx="46" cy="104" rx="9" ry="6" fill="#14264D"/>'
        . '<ellipse cx="74" cy="104" rx="9" ry="6" fill="#14264D"/>'
        . '<ellipse cx="60" cy="70" rx="38" ry="34" style="fill:var(--sky)" stroke="#14264D" stroke-width="4"/>'
        . '<path d="M37 54Q41 45 52 42" fill="none" stroke="#FFFFFF" stroke-width="4" stroke-linecap="round" opacity=".85"/>'
        . $eyeL . $eyeR
        . '<ellipse cx="35" cy="75" rx="6" ry="3.6" fill="#FF8FB1" opacity=".75"/>'
        . '<ellipse cx="85" cy="75" rx="6" ry="3.6" fill="#FF8FB1" opacity=".75"/>'
        . $mouth
        . '<g transform="translate(-2 -13)">'
        . '<path d="M84 16L46 30l15 5-3 12z" fill="#FFC83A" stroke="#14264D" stroke-width="3" stroke-linejoin="round"/>'
        . '<path d="M84 16L61 35" fill="none" stroke="#14264D" stroke-width="2.4" stroke-linecap="round"/>'
        . '</g></svg>';
}

/**
 * Mencetak bagian pembuka dokumen HTML + sidebar desktop (jika login).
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
  <meta name="theme-color" content="#1F4FA8">
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
  <title><?= e($title) ?> - NEXTU</title>
  <link rel="manifest" href="<?= e(base_url('manifest.json')) ?>">
  <link rel="icon" type="image/svg+xml" href="<?= e(asset_url('assets/img/logo.svg')) ?>">
  <link rel="stylesheet" href="<?= e(asset_url('assets/css/fonts.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset_url('assets/css/app.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset_url('assets/css/print.css')) ?>" media="print">
</head>
<body>
<div class="app-shell<?= $hasNav ? '' : ' no-nav' ?>">
  <?php if ($hasNav): ?>
    <aside class="sidebar" aria-label="Navigasi desktop">
      <a class="topbar-brand" href="<?= e(base_url($isBk ? 'bk/dashboard.php' : 'pages/home.php')) ?>">
        <img src="<?= e(asset_url('assets/img/logo.svg')) ?>" alt="" width="36" height="36">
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
        <div style="font-weight:800;color:var(--text)"><?= e($user['nama_lengkap']) ?></div>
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
        <img src="<?= e(asset_url('assets/img/logo.svg')) ?>" alt="" width="34" height="34">
        <span>NEXTU</span>
      </a>
      <?php if ($hasNav): ?>
        <div class="topbar-context">
          <?php if ($isBk): ?>
            Area Guru BK / Peneliti<?= !empty($user['asal_sekolah']) ? ' - ' . e($user['asal_sekolah']) : '' ?>
          <?php else: ?>
            Next You, Better Future<?= !empty($user['jenjang_kelas']) ? ' - ' . e($user['jenjang_kelas']) : '' ?>
          <?php endif; ?>
        </div>
      <?php endif; ?>
      <div class="topbar-actions">
        <button type="button" class="icon-btn" data-theme-toggle aria-label="Ganti tema tampilan">
          <span data-icon-dark><?= icon_svg('moon', 19) ?></span>
          <span data-icon-light style="display:none"><?= icon_svg('sun', 19) ?></span>
        </button>
      </div>
    </header>

    <main class="container">
    <?php
    if ($flash):
    ?>
      <div class="toast-stack" id="toast-stack" aria-live="polite">
        <div class="toast-item toast-<?= e($flash['type']) ?>" role="status" data-auto-dismiss="4000">
          <div class="toast-body"><?= e($flash['message']) ?></div>
          <button type="button" class="toast-close" data-toast-close aria-label="Tutup notifikasi"><?= icon_svg('close', 16) ?></button>
        </div>
      </div>
    <?php
    endif;
}

/**
 * Mencetak bagian penutup dokumen HTML + Bottom Nav & Sheet Menu mobile (Pola A) + skrip.
 */
function render_footer(string $activeNav = '', bool $showNav = true): void
{
    $user = current_user();
    $isBk = $user && $user['peran'] === 'guru_bk';
    $hasNav = $showNav && $user !== null;

    $sheetActive = $isBk
        ? in_array($activeNav, ['materials', 'worksheets'], true)
        : in_array($activeNav, ['screening', 'materials', 'majors', 'plan', 'consultation', 'eval', 'worksheets', 'profile'], true);
    ?>
    </main>
  </div>
</div>

<?php if ($hasNav): ?>
  <div class="sheet-backdrop" id="sheet-backdrop" hidden></div>

  <section class="bottom-sheet" id="mobile-menu-sheet" aria-label="Menu lainnya" aria-hidden="true">
    <div class="sheet-handle" aria-hidden="true"></div>
    <div class="sheet-header">
      <div>
        <div style="font-family:var(--font-display);font-weight:800;font-size:1.15rem;color:var(--text)">Menu Lainnya</div>
        <div class="small muted"><?= e($user['nama_lengkap']) ?> - <?= e($isBk ? 'Guru BK / Peneliti' : ($user['jenjang_kelas'] ?? 'Siswa')) ?></div>
      </div>
      <button type="button" class="icon-btn" data-sheet-close aria-label="Tutup menu">
        <?= icon_svg('close', 19) ?>
      </button>
    </div>

    <nav class="sheet-grid" aria-label="Daftar menu tambahan">
      <?php if ($isBk): ?>
        <a href="<?= e(base_url('pages/materials.php')) ?>" class="sheet-link<?= $activeNav === 'materials' ? ' active' : '' ?>">
          <?= icon_svg('book', 20) ?><span>Ruang Materi & Teori</span>
        </a>
        <a href="<?= e(base_url('pages/offline_worksheets.php')) ?>" class="sheet-link<?= $activeNav === 'worksheets' ? ' active' : '' ?>">
          <?= icon_svg('printer', 20) ?><span>Lembar Kerja Luring</span>
        </a>
      <?php else: ?>
        <a href="<?= e(base_url('pages/screening.php')) ?>" class="sheet-link<?= $activeNav === 'screening' ? ' active' : '' ?>">
          <?= icon_svg('shield', 20) ?><span>Skrining Awal</span>
        </a>
        <a href="<?= e(base_url('pages/materials.php')) ?>" class="sheet-link<?= $activeNav === 'materials' ? ' active' : '' ?>">
          <?= icon_svg('book', 20) ?><span>Ruang Materi</span>
        </a>
        <a href="<?= e(base_url('pages/majors.php')) ?>" class="sheet-link<?= $activeNav === 'majors' ? ' active' : '' ?>">
          <?= icon_svg('cap', 20) ?><span>Rekomendasi Jurusan</span>
        </a>
        <a href="<?= e(base_url('pages/plan.php')) ?>" class="sheet-link<?= $activeNav === 'plan' ? ' active' : '' ?>">
          <?= icon_svg('calendar', 20) ?><span>Perencanaan Karier</span>
        </a>
        <a href="<?= e(base_url('pages/consultation.php')) ?>" class="sheet-link<?= $activeNav === 'consultation' ? ' active' : '' ?>">
          <?= icon_svg('chat', 20) ?><span>Konsultasi BK</span>
        </a>
        <a href="<?= e(base_url('pages/reflection_eval.php')) ?>" class="sheet-link<?= $activeNav === 'eval' ? ' active' : '' ?>">
          <?= icon_svg('star', 20) ?><span>Refleksi & Evaluasi</span>
        </a>
        <a href="<?= e(base_url('pages/offline_worksheets.php')) ?>" class="sheet-link<?= $activeNav === 'worksheets' ? ' active' : '' ?>">
          <?= icon_svg('printer', 20) ?><span>Lembar Kerja Luring</span>
        </a>
        <a href="<?= e(base_url('pages/profile.php')) ?>" class="sheet-link<?= $activeNav === 'profile' ? ' active' : '' ?>">
          <?= icon_svg('user', 20) ?><span>Profil & Privasi</span>
        </a>
      <?php endif; ?>
    </nav>

    <div class="sheet-footer">
      <a href="<?= e(base_url('pages/logout.php')) ?>" class="btn btn-quiet-danger btn-sm btn-block">
        <?= icon_svg('logout', 17) ?><span>Keluar dari Akun</span>
      </a>
    </div>
  </section>

  <nav class="bottom-nav" aria-label="Navigasi bawah">
    <?php if ($isBk): ?>
      <a href="<?= e(base_url('bk/dashboard.php')) ?>" class="<?= $activeNav === 'bk_dashboard' ? 'active' : '' ?>"><?= icon_svg('home', 22) ?><span>Beranda</span></a>
      <a href="<?= e(base_url('bk/students.php')) ?>" class="<?= $activeNav === 'bk_students' ? 'active' : '' ?>"><?= icon_svg('users', 22) ?><span>Siswa</span></a>
      <a href="<?= e(base_url('bk/consultations.php')) ?>" class="<?= $activeNav === 'bk_consultations' ? 'active' : '' ?>"><?= icon_svg('chat', 22) ?><span>Konsul</span></a>
      <a href="<?= e(base_url('bk/evaluations.php')) ?>" class="<?= $activeNav === 'bk_evaluations' ? 'active' : '' ?>"><?= icon_svg('chart', 22) ?><span>Evaluasi</span></a>
      <button type="button" class="bottom-nav-btn<?= $sheetActive ? ' active' : '' ?>" data-sheet-open aria-controls="mobile-menu-sheet" aria-expanded="false">
        <?= icon_svg('menu', 22) ?><span>Menu</span>
      </button>
    <?php else: ?>
      <a href="<?= e(base_url('pages/home.php')) ?>" class="<?= $activeNav === 'home' ? 'active' : '' ?>"><?= icon_svg('home', 22) ?><span>Beranda</span></a>
      <a href="<?= e(base_url('pages/holland_intro.php')) ?>" class="<?= $activeNav === 'holland' ? 'active' : '' ?>"><?= icon_svg('clipboard', 22) ?><span>Tes</span></a>
      <a href="<?= e(base_url('pages/explore.php')) ?>" class="<?= $activeNav === 'explore' ? 'active' : '' ?>"><?= icon_svg('briefcase', 22) ?><span>Karier</span></a>
      <a href="<?= e(base_url('pages/report.php')) ?>" class="<?= $activeNav === 'report' ? 'active' : '' ?>"><?= icon_svg('file', 22) ?><span>Rapor</span></a>
      <button type="button" class="bottom-nav-btn<?= $sheetActive ? ' active' : '' ?>" data-sheet-open aria-controls="mobile-menu-sheet" aria-expanded="false">
        <?= icon_svg('menu', 22) ?><span>Menu</span>
      </button>
    <?php endif; ?>
  </nav>
<?php endif; ?>

<script src="<?= e(asset_url('assets/js/app.js')) ?>" defer></script>
<script src="<?= e(asset_url('assets/js/offline.js')) ?>" defer></script>
</body>
</html>
    <?php
}
