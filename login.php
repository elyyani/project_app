<?php
/**
 * login.php
 * Halaman Login & Pendaftaran Akun Customer - FutsalHub Arena
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/BookingEngine.php';

$engine = new BookingEngine();
$loggedInCustomer = getLoggedInCustomer();
if ($loggedInCustomer) {
    header('Location: profil.php', true, 302);
    exit;
}

$redirectTarget = sanitizeLocalRedirect(
    $_POST['redirect'] ?? $_GET['redirect'] ?? 'index.php#bookingFlowSection',
    'index.php#bookingFlowSection'
);
$activeTab = (($_POST['form_action'] ?? $_GET['tab'] ?? 'login') === 'register') ? 'register' : 'login';
$reason = trim((string)($_GET['reason'] ?? ''));

$errorMsg = '';
$successMsg = '';
$formName = '';
$formPhone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$loggedInCustomer) {
    $formAction = $_POST['form_action'] ?? 'login';

    try {
        if ($formAction === 'register') {
            $activeTab = 'register';
            $formName  = trim((string)($_POST['name'] ?? ''));
            $formPhone = trim((string)($_POST['phone_number'] ?? ''));
            $password  = (string)($_POST['password'] ?? '');
            $confirm   = (string)($_POST['password_confirm'] ?? '');

            if ($password !== $confirm) {
                throw new InvalidArgumentException('Konfirmasi password tidak cocok.');
            }

            $customer = $engine->registerCustomer($formName, $formPhone, $password);
            setCustomerSession($customer);
            header('Location: ' . $redirectTarget, true, 302);
            exit;
        } else {
            $activeTab = 'login';
            $formPhone = trim((string)($_POST['phone_number'] ?? ''));
            $password  = (string)($_POST['password'] ?? '');

            $customer = $engine->loginCustomer($formPhone, $password);
            setCustomerSession($customer);
            header('Location: ' . $redirectTarget, true, 302);
            exit;
        }
    } catch (Exception $e) {
        $errorMsg = $e->getMessage();
    }
}

$myBookings = [];
if ($loggedInCustomer) {
    $myBookings = $engine->getCustomerBookings((int)$loggedInCustomer['id']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $loggedInCustomer ? 'Akun Pelanggan' : 'Login & Daftar' ?> - <?= htmlspecialchars(VENUE_NAME) ?></title>

  <script>
    (function() {
      try {
        var savedTheme = localStorage.getItem('futsal_theme');
        var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        var activeTheme = savedTheme || (prefersDark ? 'dark' : 'light');
        if (activeTheme === 'dark') {
          document.documentElement.classList.add('dark');
        } else {
          document.documentElement.classList.remove('dark');
        }
        document.documentElement.setAttribute('data-theme', activeTheme);
        document.documentElement.style.colorScheme = activeTheme;
      } catch (e) {}
    })();
  </script>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <header class="site-header">
    <div class="header-inner">
      <a href="index.php" class="brand-link" aria-label="Beranda FutsalHub Arena">
        <div class="brand-mark" aria-hidden="true">
          <svg class="icon-svg-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="2" y="4" width="20" height="16" rx="2"/>
            <line x1="12" y1="4" x2="12" y2="20"/>
            <circle cx="12" cy="12" r="3"/>
          </svg>
        </div>
        <div class="brand-meta">
          <span class="brand-name"><?= htmlspecialchars(VENUE_NAME) ?></span>
          <span class="brand-tagline">Akun Pelanggan</span>
        </div>
      </a>

      <nav class="nav-menu" aria-label="Navigasi utama">
        <a href="index.php#top" class="nav-link-item">Beranda</a>
        <a href="index.php#keunggulan" class="nav-link-item">Fasilitas</a>
        <a href="index.php#lapangan" class="nav-link-item">Lapangan</a>
        <a href="index.php#bookingFlowSection" class="nav-link-item">Jadwal &amp; Booking</a>
      </nav>

      <div class="header-actions">
        <button type="button" class="mobile-menu-btn" onclick="toggleMobileMenu()" title="Buka Menu" aria-label="Buka Menu">
          <svg class="icon-svg-lg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>

        <button type="button" id="themeToggleBtn" class="theme-toggle-btn" onclick="toggleTheme()" title="Ganti Tema" aria-label="Ganti Tema">
          <svg id="themeIconSun" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display: none;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
          </svg>
          <svg id="themeIconMoon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display: block;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
          </svg>
        </button>

        <?php if ($loggedInCustomer): ?>
          <a href="logout.php?redirect=index.php" class="btn-header-logout">Keluar</a>
        <?php else: ?>
          <a href="login.php" class="btn-header-login active-login">Login</a>
        <?php endif; ?>
      </div>
    </div>

    <div id="mobileDrawer" class="mobile-drawer">
      <a href="index.php#top" class="nav-link-item">Beranda</a>
      <a href="index.php#keunggulan" class="nav-link-item">Fasilitas</a>
      <a href="index.php#lapangan" class="nav-link-item">Lapangan</a>
      <a href="index.php#bookingFlowSection" class="nav-link-item">Jadwal &amp; Booking</a>
      <?php if ($loggedInCustomer): ?>
        <a href="logout.php?redirect=index.php" class="nav-link-item">Keluar (<?= htmlspecialchars($loggedInCustomer['name']) ?>)</a>
      <?php endif; ?>
    </div>
  </header>

  <main class="container auth-page-wrap">

    <?php if ($loggedInCustomer): ?>
      <div class="auth-card" style="max-width: 680px;">
        <div class="auth-profile-head">
          <div>
            <span class="section-tag">Akun Terverifikasi</span>
            <h1 class="auth-title" style="margin-top: 0.25rem;"><?= htmlspecialchars($loggedInCustomer['name']) ?></h1>
            <p class="auth-subtitle font-mono">WhatsApp: <?= htmlspecialchars($loggedInCustomer['phone_number']) ?></p>
          </div>
          <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <a href="index.php#bookingFlowSection" class="btn-primary-brand">Pesan Lapangan</a>
            <a href="logout.php?redirect=index.php" class="btn-secondary-outline">Keluar</a>
          </div>
        </div>

        <div class="auth-divider"></div>

        <div>
          <h2 style="font-family: var(--font-display); font-size: 1.05rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.85rem;">
            Reservasi Saya
          </h2>

          <?php if (empty($myBookings)): ?>
            <div style="background: var(--bg-subtle); border: 1px dashed var(--border); border-radius: var(--radius-md); padding: 1.5rem; text-align: center; color: var(--text-muted); font-size: 0.875rem;">
              Anda belum memiliki riwayat booking lapangan. Silakan pilih jadwal bermain terlebih dahulu.
            </div>
          <?php else: ?>
            <div class="my-tickets-list">
              <?php foreach ($myBookings as $b):
                $startH = sprintf('%02d:00', $b['slot_hour']);
                $endH   = sprintf('%02d:00', $b['slot_hour'] + 1);
              ?>
                <div class="my-ticket-item">
                  <div>
                    <div class="font-mono" style="font-weight: 700; color: var(--brand-text); font-size: 0.92rem;">
                      <?= htmlspecialchars($b['booking_code']) ?>
                    </div>
                    <div style="font-size: 0.84rem; color: var(--text-main); font-weight: 600; margin-top: 2px;">
                      <?= htmlspecialchars($b['court_name']) ?>
                    </div>
                    <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 2px;">
                      <?= htmlspecialchars($b['booking_date']) ?> &bull; <?= $startH ?> - <?= $endH ?> WIB &bull; Rp <?= number_format((float)$b['total_price'], 0, ',', '.') ?>
                    </div>
                  </div>
                  <div>
                    <a href="tiket.php?code=<?= urlencode($b['booking_code']) ?>" class="btn-secondary-outline" style="padding: 0.45rem 0.9rem; font-size: 0.8rem;">
                      Buka E-Tiket
                    </a>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

    <?php else: ?>
      <div class="auth-card">
        <div style="text-align: center; margin-bottom: 1.35rem;">
          <span class="section-tag">Akses Pelanggan</span>
          <h1 class="auth-title" style="margin-top: 0.25rem;">Masuk atau Daftar Akun</h1>
          <p class="auth-subtitle">Masuk terlebih dahulu untuk mengunci jadwal dan memesan lapangan futsal.</p>
        </div>

        <?php if ($reason === 'booking' && $errorMsg === ''): ?>
          <div class="auth-alert info">
            Silakan login atau daftar akun terlebih dahulu sebelum melanjutkan reservasi lapangan.
          </div>
        <?php endif; ?>

        <?php if ($errorMsg !== ''): ?>
          <div class="auth-alert error">
            <?= htmlspecialchars($errorMsg) ?>
          </div>
        <?php endif; ?>

        <div class="auth-tabs" role="tablist">
          <button type="button" id="authTabLogin" class="auth-tab-btn <?= $activeTab === 'login' ? 'active' : '' ?>" onclick="switchAuthTab('login')">
            Login
          </button>
          <button type="button" id="authTabRegister" class="auth-tab-btn <?= $activeTab === 'register' ? 'active' : '' ?>" onclick="switchAuthTab('register')">
            Daftar
          </button>
        </div>

        <!-- Form Login -->
        <form id="loginForm" method="POST" action="login.php" style="display: <?= $activeTab === 'login' ? 'flex' : 'none' ?>; flex-direction: column; gap: 0.95rem;">
          <input type="hidden" name="form_action" value="login">
          <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirectTarget) ?>">

          <div class="control-group">
            <label class="control-label" for="loginPhone">Nomor WhatsApp</label>
            <input type="tel" id="loginPhone" name="phone_number" class="text-input" placeholder="Contoh: 081234567890" value="<?= $activeTab === 'login' ? htmlspecialchars($formPhone) : '' ?>" required>
          </div>

          <div class="control-group">
            <label class="control-label" for="loginPassword">Password</label>
            <input type="password" id="loginPassword" name="password" class="text-input" placeholder="Masukkan password Anda" required>
          </div>

          <button type="submit" class="btn-primary-brand" style="width: 100%; padding: 0.8rem; margin-top: 0.25rem;">
            Login
          </button>
        </form>

        <!-- Form Daftar -->
        <form id="registerForm" method="POST" action="login.php" style="display: <?= $activeTab === 'register' ? 'flex' : 'none' ?>; flex-direction: column; gap: 0.95rem;">
          <input type="hidden" name="form_action" value="register">
          <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirectTarget) ?>">

          <div class="control-group">
            <label class="control-label" for="regName">Nama Lengkap / Nama Tim</label>
            <input type="text" id="regName" name="name" class="text-input" placeholder="Contoh: Ferry (Spartan FC)" value="<?= htmlspecialchars($formName) ?>" minlength="2" required>
          </div>

          <div class="control-group">
            <label class="control-label" for="regPhone">Nomor WhatsApp Aktif</label>
            <input type="tel" id="regPhone" name="phone_number" class="text-input" placeholder="Contoh: 081234567890" value="<?= $activeTab === 'register' ? htmlspecialchars($formPhone) : '' ?>" required>
          </div>

          <div class="control-group">
            <label class="control-label" for="regPassword">Password (min. 6 karakter)</label>
            <input type="password" id="regPassword" name="password" class="text-input" placeholder="Minimal 6 karakter" minlength="6" required>
          </div>

          <div class="control-group">
            <label class="control-label" for="regPasswordConfirm">Konfirmasi Password</label>
            <input type="password" id="regPasswordConfirm" name="password_confirm" class="text-input" placeholder="Ulangi password" minlength="6" required>
          </div>

          <button type="submit" class="btn-primary-brand" style="width: 100%; padding: 0.8rem; margin-top: 0.25rem;">
            Daftar
          </button>
        </form>
      </div>
    <?php endif; ?>

  </main>

  <footer class="site-footer">
    <div class="footer-bottom">
      <div>&copy; <?= date('Y') ?> <?= htmlspecialchars(VENUE_NAME) ?>.</div>
      <div>Sistem Reservasi Lapangan Futsal</div>
    </div>
  </footer>

  <script>
    function toggleTheme() {
      const isDark = document.documentElement.classList.contains('dark');
      const targetTheme = isDark ? 'light' : 'dark';
      if (targetTheme === 'dark') {
        document.documentElement.classList.add('dark');
      } else {
        document.documentElement.classList.remove('dark');
      }
      document.documentElement.setAttribute('data-theme', targetTheme);
      document.documentElement.style.colorScheme = targetTheme;
      localStorage.setItem('futsal_theme', targetTheme);
      syncThemeIcons(targetTheme);
    }

    function syncThemeIcons(theme) {
      const sun = document.getElementById('themeIconSun');
      const moon = document.getElementById('themeIconMoon');
      if (theme === 'dark') {
        if (sun) sun.style.display = 'block';
        if (moon) moon.style.display = 'none';
      } else {
        if (sun) sun.style.display = 'none';
        if (moon) moon.style.display = 'block';
      }
    }

    function toggleMobileMenu() {
      const d = document.getElementById('mobileDrawer');
      if (d) d.classList.toggle('open');
    }

    function switchAuthTab(tab) {
      const loginForm = document.getElementById('loginForm');
      const registerForm = document.getElementById('registerForm');
      const btnLogin = document.getElementById('authTabLogin');
      const btnReg = document.getElementById('authTabRegister');

      if (!loginForm || !registerForm) return;
      if (tab === 'register') {
        loginForm.style.display = 'none';
        registerForm.style.display = 'flex';
        btnReg.classList.add('active');
        btnLogin.classList.remove('active');
      } else {
        registerForm.style.display = 'none';
        loginForm.style.display = 'flex';
        btnLogin.classList.add('active');
        btnReg.classList.remove('active');
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      const currentTheme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
      syncThemeIcons(currentTheme);
    });
  </script>
</body>
</html>
