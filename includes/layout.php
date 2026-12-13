<?php
function renderUserHeader(array $user, string $activePage, string $pageTitle, string $eyebrow = 'RUANG PRIBADI TERENKRIPSI'): void {
    $flash = getFlash();
    $initials = strtoupper(substr($user['nama'], 0, 1));
    $parts = explode(' ', trim($user['nama']));
    $shortName = $parts[0] . (isset($parts[1]) ? ' ' . strtoupper(substr($parts[1], 0, 1)) . '.' : '');

    // Halaman Profil, Ubah Profil / Pengaturan Akun, dan Konfirmasi Log Out
    // otomatis memindahkan navigasi ke ATAS pada semua perangkat.
    $isProfileOrAccountTopNav = in_array($activePage, ['profil', 'akun', 'logout'], true);

    $topAccountTabs = [
        ['key' => 'dashboard', 'href' => 'dashboard.php', 'label' => 'Dashboard'],
        ['key' => 'profil',    'href' => 'profil-kesehatan.php', 'label' => 'Profil Kesehatan'],
        ['key' => 'akun',      'href' => 'akun.php', 'label' => 'Ubah Profil & Setting'],
        ['key' => 'logout',    'href' => 'auth.php?action=confirm_logout', 'label' => 'Log Out'],
    ];
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> — HEALO</title>
  <link rel="stylesheet" href="assets/style.css?v=8">
</head>
<body class="app-body <?= $isProfileOrAccountTopNav ? 'mode-top-nav' : '' ?>">
  <div class="app-shell">
    <?php if (!$isProfileOrAccountTopNav): ?>
    <!-- Sidebar Desktop (Laptop / PC) -->
    <aside class="sidebar anim-slide-down">
      <div class="brand-box">
        <a href="dashboard.php" class="brand-logo">
          <span class="brand-mark">H</span>
          <span class="brand-text">healo</span>
        </a>
        <div class="brand-sub">RUANG SEHAT PRIBADIMU</div>
      </div>

      <nav class="side-nav">
        <div class="nav-group-label">BERANDA</div>
        <a href="dashboard.php" class="nav-item <?= $activePage === 'dashboard' ? 'active' : '' ?>">Dashboard</a>

        <div class="nav-group-label">KESEHATAN PRIBADI</div>
        <a href="profil-kesehatan.php" class="nav-item <?= $activePage === 'profil' ? 'active' : '' ?>">Profil Kesehatan</a>
        <a href="bmi.php" class="nav-item <?= $activePage === 'bmi' ? 'active' : '' ?>">BMI &amp; Berat Badan</a>
        <a href="jurnal.php" class="nav-item <?= $activePage === 'jurnal' ? 'active' : '' ?>">Jurnal Kesehatan</a>

        <div class="nav-group-label">NUTRISI &amp; MAKANAN</div>
        <a href="ringkasan-nutrisi.php" class="nav-item <?= $activePage === 'ringkasan' ? 'active' : '' ?>">Ringkasan Nutrisi</a>
        <a href="catat-makanan.php" class="nav-item <?= $activePage === 'makanan' ? 'active' : '' ?>">Catat Makanan</a>
        <a href="analisis-foto.php" class="nav-item <?= $activePage === 'foto' ? 'active' : '' ?>">Analisis Foto AI</a>
        <a href="menu-sehat.php" class="nav-item <?= $activePage === 'menu' ? 'active' : '' ?>">Menu Sehat</a>
        <a href="target-nutrisi.php" class="nav-item <?= $activePage === 'target' ? 'active' : '' ?>">Target Nutrisi</a>
      </nav>

      <div class="privacy-card">
        <div class="privacy-title">Privasi adalah prioritas</div>
        <p>Catatanmu terenkripsi dan hanya dapat diakses olehmu.</p>
      </div>
    </aside>
    <?php endif; ?>

    <!-- Main Area -->
    <div class="main-wrapper">
      <header class="topbar anim-slide-down">
        <div style="display:flex; align-items:center; gap:14px; flex-wrap:wrap;">
          <?php if ($isProfileOrAccountTopNav): ?>
            <a href="dashboard.php" class="brand-logo">
              <span class="brand-mark">H</span>
              <span class="brand-text">healo</span>
            </a>
          <?php endif; ?>
          <div>
            <div class="eyebrow"><?= e($eyebrow) ?></div>
            <h1 class="page-title"><?= e($pageTitle) ?></h1>
          </div>
        </div>
        <div class="topbar-actions">
          <span class="pill-badge">ID / EN</span>
          <div class="account-dropdown" id="accountDropdown">
            <button type="button" class="account-trigger" id="accountTrigger" aria-expanded="false" aria-haspopup="true">
              <span class="avatar"><?= e($initials) ?></span>
              <span><?= e($shortName) ?></span>
              <span class="chevron-icon" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
              </span>
            </button>
            <div class="account-menu" role="menu">
              <div class="account-menu-head">
                <strong><?= e($user['nama']) ?></strong>
                <span><?= e($user['email']) ?></span>
              </div>
              <a href="profil-kesehatan.php" class="account-menu-item <?= $activePage === 'profil' ? 'active' : '' ?>" role="menuitem">Profil Kesehatan</a>
              <a href="akun.php#identitas" class="account-menu-item <?= $activePage === 'akun' ? 'active' : '' ?>" role="menuitem">Ubah Profil &amp; Bahasa</a>
              <a href="akun.php#keamanan" class="account-menu-item" role="menuitem">Keamanan &amp; Kata Sandi</a>
              <a href="akun.php#hapus-akun" class="account-menu-item" role="menuitem">Setting &amp; Kelola Akun</a>
              <div class="account-menu-divider"></div>
              <a href="auth.php?action=confirm_logout" class="account-menu-item danger <?= $activePage === 'logout' ? 'active' : '' ?>" role="menuitem">Log Out</a>
            </div>
          </div>
        </div>
      </header>

      <?php if ($isProfileOrAccountTopNav): ?>
      <nav class="top-account-nav anim-slide-down" aria-label="Navigasi Profil dan Akun">
        <div class="top-account-links">
          <?php foreach ($topAccountTabs as $tabItem): ?>
            <a href="<?= e($tabItem['href']) ?>" class="top-nav-pill <?= $activePage === $tabItem['key'] ? 'active' : '' ?>">
              <?= e($tabItem['label']) ?>
            </a>
          <?php endforeach; ?>
        </div>
      </nav>
      <?php endif; ?>

      <main class="content-area">
        <?php if ($flash): ?>
          <div class="alert alert-<?= e($flash['type']) ?>">
            <?= e($flash['message']) ?>
          </div>
        <?php endif; ?>
    <?php
}

function renderUserFooter(string $activePage): void {
    $isProfileOrAccountTopNav = in_array($activePage, ['profil', 'akun', 'logout'], true);
    ?>
        <footer class="app-footer reveal-card">
          <span><strong>healo</strong> &middot; Data milikmu. Kendali di tanganmu.</span>
          <span>Pemantauan mandiri, bukan diagnosis medis.</span>
        </footer>
      </main>
    </div>
  </div>

  <?php if (!$isProfileOrAccountTopNav): ?>
  <!-- Bottom Nav Mobile / Tablet (HP & Tab) -->
  <nav class="bottom-nav">
    <a href="dashboard.php" class="bnav-item <?= $activePage === 'dashboard' ? 'active' : '' ?>">Home</a>
    <a href="bmi.php" class="bnav-item <?= $activePage === 'bmi' ? 'active' : '' ?>">BMI</a>
    <a href="jurnal.php" class="bnav-item <?= $activePage === 'jurnal' ? 'active' : '' ?>">Jurnal</a>
    <a href="catat-makanan.php" class="bnav-item <?= in_array($activePage, ['makanan','foto','ringkasan','menu','target']) ? 'active' : '' ?>">Nutrisi</a>
    <a href="profil-kesehatan.php" class="bnav-item <?= in_array($activePage, ['profil','akun']) ? 'active' : '' ?>">Profil</a>
  </nav>
  <?php endif; ?>

  <script>
    (function () {
      var dropdown = document.getElementById('accountDropdown');
      var trigger = document.getElementById('accountTrigger');
      if (dropdown && trigger) {
        trigger.addEventListener('click', function (e) {
          e.stopPropagation();
          var isOpen = dropdown.classList.toggle('open');
          trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
        document.addEventListener('click', function (e) {
          if (!dropdown.contains(e.target)) {
            dropdown.classList.remove('open');
            trigger.setAttribute('aria-expanded', 'false');
          }
        });
        document.addEventListener('keydown', function (e) {
          if (e.key === 'Escape') {
            dropdown.classList.remove('open');
            trigger.setAttribute('aria-expanded', 'false');
          }
        });
      }

      document.querySelectorAll('.progress-fill').forEach(function (el) {
        var inlineWidth = el.style.width;
        var target = el.getAttribute('data-target-width') || inlineWidth;
        if (target) {
          el.style.width = '0%';
          requestAnimationFrame(function () {
            setTimeout(function () {
              el.style.width = target;
            }, 180);
          });
        }
      });

      document.querySelectorAll('.bar-stick, .dash-bar-fill').forEach(function (bar, i) {
        var h = bar.getAttribute('data-target-height') || bar.style.height;
        if (h) {
          bar.style.height = '0%';
          requestAnimationFrame(function () {
            setTimeout(function () {
              bar.style.height = h;
            }, 150 + i * 60);
          });
        }
      });

      var cards = Array.from(document.querySelectorAll('.content-area .card'));
      cards.forEach(function (card, idx) {
        if (!card.classList.contains('reveal-card')) {
          card.classList.add('reveal-card');
          card.style.setProperty('--delay', Math.min(idx * 0.065, 0.36) + 's');
        }
      });

      var targets = document.querySelectorAll('.reveal-card');
      if ('IntersectionObserver' in window && targets.length) {
        var io = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-visible');
              io.unobserve(entry.target);
            }
          });
        }, { threshold: 0.06 });
        targets.forEach(function (el) { io.observe(el); });
      } else {
        targets.forEach(function (el) { el.classList.add('is-visible'); });
      }
    })();
  </script>
</body>
</html>
    <?php
}

function renderAdminHeader(array $admin, string $activePage, string $pageTitle): void {
    $flash = getFlash();
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> — Admin HEALO</title>
  <link rel="stylesheet" href="../assets/style.css?v=8">
</head>
<body class="app-body">
  <div class="app-shell">
    <aside class="sidebar anim-slide-down">
      <div class="brand-box">
        <a href="menu-sehat.php" class="brand-logo">
          <span class="brand-mark">H</span>
          <span class="brand-text">healo</span>
        </a>
        <div class="brand-sub">PANEL OPERASIONAL</div>
      </div>

      <nav class="side-nav">
        <div class="nav-group-label">KATALOG &amp; OPERASIONAL</div>
        <a href="menu-sehat.php" class="nav-item <?= $activePage === 'menu' ? 'active' : '' ?>">Master Data Menu Sehat</a>
        <a href="audit-log.php" class="nav-item <?= $activePage === 'audit' ? 'active' : '' ?>">Metrik &amp; Audit Sistem</a>
      </nav>

      <div class="privacy-card">
        <div class="privacy-title">Privasi adalah prioritas</div>
        <p>Admin tidak dapat membuka data kesehatan pribadi pengguna.</p>
      </div>
    </aside>

    <div class="main-wrapper">
      <header class="topbar anim-slide-down">
        <div>
          <div class="eyebrow">ADMIN AKSES TERBATAS</div>
          <h1 class="page-title"><?= e($pageTitle) ?></h1>
        </div>
        <div class="topbar-actions">
          <span class="pill-badge">ID / EN</span>
          <span class="user-chip">
            <span class="avatar">A</span>
            <span>Admin</span>
          </span>
          <a href="../auth.php?action=logout" class="btn btn-ghost btn-sm">Keluar</a>
        </div>
      </header>

      <main class="content-area">
        <?php if ($flash): ?>
          <div class="alert alert-<?= e($flash['type']) ?>">
            <?= e($flash['message']) ?>
          </div>
        <?php endif; ?>
    <?php
}

function renderAdminFooter(string $activePage): void {
    ?>
        <footer class="app-footer reveal-card">
          <span><strong>healo</strong> &middot; Data milikmu. Kendali di tanganmu.</span>
          <span>Batas akses admin: hanya katalog &amp; metrik agregat.</span>
        </footer>
      </main>
    </div>
  </div>

  <!-- Mobile Nav khusus Admin (sesuai Use Case Admin: UC-02 & UC-12) -->
  <nav class="bottom-nav bottom-nav-admin">
    <a href="menu-sehat.php" class="bnav-item <?= $activePage === 'menu' ? 'active' : '' ?>">Kelola Menu Sehat</a>
    <a href="audit-log.php" class="bnav-item <?= $activePage === 'audit' ? 'active' : '' ?>">Audit &amp; Metrik</a>
    <a href="../auth.php?action=logout" class="bnav-item">Keluar</a>
  </nav>
</body>
</html>
    <?php
}
