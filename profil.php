<?php
/**
 * profil.php
 * Halaman Profil Pelanggan & Riwayat Booking Pribadi - FutsalHub Arena
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/BookingEngine.php';

$loggedInCustomer = getLoggedInCustomer();
if (!$loggedInCustomer) {
    header('Location: login.php?redirect=' . urlencode('profil.php'), true, 302);
    exit;
}

$engine = new BookingEngine();
$profile = $engine->getCustomerProfile((int)$loggedInCustomer['id']) ?? $loggedInCustomer;
$bookings = $engine->getCustomerBookings((int)$loggedInCustomer['id']);

$initials = strtoupper(mb_substr(trim((string)$profile['name']), 0, 1) ?: 'P');
$memberSince = !empty($profile['created_at']) ? date('d M Y', strtotime((string)$profile['created_at'])) : date('d M Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil &amp; Riwayat Booking - <?= htmlspecialchars(VENUE_NAME) ?></title>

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
          <span class="brand-tagline">Profil Pelanggan</span>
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

        <a href="profil.php" class="header-user-pill active-pill" title="Profil &amp; Riwayat Booking">
          <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/>
          </svg>
          <span><?= htmlspecialchars((string)$profile['name']) ?></span>
        </a>
        <a href="logout.php?redirect=index.php" class="btn-header-logout">Keluar</a>
      </div>
    </div>

    <div id="mobileDrawer" class="mobile-drawer">
      <a href="index.php#top" class="nav-link-item">Beranda</a>
      <a href="index.php#keunggulan" class="nav-link-item">Fasilitas</a>
      <a href="index.php#lapangan" class="nav-link-item">Lapangan</a>
      <a href="index.php#bookingFlowSection" class="nav-link-item">Jadwal &amp; Booking</a>
      <a href="profil.php" class="nav-link-item active">Profil &amp; Riwayat Booking</a>
      <a href="logout.php?redirect=index.php" class="nav-link-item">Keluar</a>
    </div>
  </header>

  <main class="container profile-page-wrap">

    <!-- Kartu Profil Pelanggan -->
    <section class="profile-hero-card">
      <div class="profile-identity">
        <div class="profile-avatar" aria-hidden="true"><?= htmlspecialchars($initials) ?></div>
        <div>
          <span class="section-tag">Akun Pelanggan</span>
          <h1 class="profile-name"><?= htmlspecialchars((string)$profile['name']) ?></h1>
          <div class="profile-meta-row">
            <span class="font-mono">WhatsApp: <strong><?= htmlspecialchars((string)$profile['phone_number']) ?></strong></span>
            <span>&bull;</span>
            <span>Terdaftar sejak <?= htmlspecialchars($memberSince) ?></span>
          </div>
        </div>
      </div>
    </section>

    <!-- Riwayat Booking Pribadi -->
    <section class="profile-history-card">
      <div class="profile-history-header">
        <div>
          <h2 style="font-family: var(--font-display); font-size: 1.2rem; font-weight: 800; color: var(--text-main);">
            Riwayat Booking Saya
          </h2>
          <p style="font-size: 0.84rem; color: var(--text-secondary); margin-top: 2px;">
            Daftar seluruh reservasi lapangan yang pernah Anda lakukan.
          </p>
        </div>
      </div>

      <?php if (empty($bookings)): ?>
        <div class="profile-empty-box">
          <div style="font-weight: 700; font-size: 1rem; color: var(--text-main); margin-bottom: 0.35rem;">
            Belum Ada Riwayat Booking
          </div>
          <p style="color: var(--text-muted); font-size: 0.86rem; max-width: 420px; margin: 0 auto 1.15rem;">
            Anda belum melakukan reservasi lapangan. Silakan pilih lapangan dan jam bermain yang tersedia.
          </p>
          <a href="index.php#bookingFlowSection" class="btn-primary-brand">
            Lihat Jadwal &amp; Booking
          </a>
        </div>
      <?php else: ?>
        <div id="myBookingsList" class="my-tickets-list">
          <?php foreach ($bookings as $b):
            $startH = sprintf('%02d:00', $b['slot_hour']);
            $endH   = sprintf('%02d:00', $b['slot_hour'] + 1);
            $paid   = (float)($b['paid_amount'] ?? $b['total_price']);
            $isCancelled = ($b['status'] === 'CANCELLED');
          ?>
            <article class="profile-booking-card">
              <div class="profile-booking-main">
                <div class="profile-booking-top">
                  <span class="font-mono profile-booking-code"><?= htmlspecialchars((string)$b['booking_code']) ?></span>
                  <?php if ($isCancelled): ?>
                    <span class="profile-status-badge cancelled">Dibatalkan</span>
                  <?php else: ?>
                    <span class="profile-status-badge settled">Lunas 100%</span>
                  <?php endif; ?>
                </div>

                <div class="profile-booking-court"><?= htmlspecialchars((string)$b['court_name']) ?></div>

                <div class="profile-booking-meta">
                  <span>Tanggal: <strong><?= htmlspecialchars((string)$b['booking_date']) ?></strong></span>
                  <span>&bull;</span>
                  <span class="font-mono">Jam: <strong><?= $startH ?> - <?= $endH ?> WIB</strong></span>
                  <span>&bull;</span>
                  <span class="font-mono" style="color: var(--accent-green-text);">
                    Rp <?= number_format($paid, 0, ',', '.') ?><?= !empty($b['payment_method']) ? ' (' . htmlspecialchars((string)$b['payment_method']) . ')' : '' ?>
                  </span>
                </div>
              </div>

              <div class="profile-booking-action">
                <a href="tiket.php?code=<?= urlencode((string)$b['booking_code']) ?>" class="btn-primary-brand" style="padding: 0.5rem 1rem; font-size: 0.82rem;">
                  Buka E-Tiket
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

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

    document.addEventListener('DOMContentLoaded', () => {
      const currentTheme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
      syncThemeIcons(currentTheme);
    });
  </script>
</body>
</html>
