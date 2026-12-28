<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil &amp; Riwayat Booking - FutsalHub Arena</title>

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
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>

  <header class="site-header">
    <div class="header-inner">
      <a href="/" class="brand-link" aria-label="Beranda FutsalHub Arena">
        <div class="brand-mark" aria-hidden="true">
          <svg class="icon-svg-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="2" y="4" width="20" height="16" rx="2"/>
            <line x1="12" y1="4" x2="12" y2="20"/>
            <circle cx="12" cy="12" r="3"/>
          </svg>
        </div>
        <div class="brand-meta">
          <span class="brand-name">FutsalHub Arena</span>
          <span class="brand-tagline">Profil Pelanggan</span>
        </div>
      </a>

      <nav class="nav-menu" aria-label="Navigasi utama">
        <a href="/#top" class="nav-link-item">Beranda</a>
        <a href="/#keunggulan" class="nav-link-item">Fasilitas</a>
        <a href="/#lapangan" class="nav-link-item">Lapangan</a>
        <a href="/#bookingFlowSection" class="nav-link-item">Jadwal &amp; Booking</a>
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

        <div id="headerAuthActions" style="display: flex; align-items: center; gap: 0.5rem;"></div>
      </div>
    </div>

    <div id="mobileDrawer" class="mobile-drawer">
      <a href="/#top" class="nav-link-item">Beranda</a>
      <a href="/#keunggulan" class="nav-link-item">Fasilitas</a>
      <a href="/#lapangan" class="nav-link-item">Lapangan</a>
      <a href="/#bookingFlowSection" class="nav-link-item">Jadwal &amp; Booking</a>
      <div id="mobileDrawerAuth"></div>
    </div>
  </header>

  <main class="container profile-page-wrap">

    <!-- Kartu Profil Pelanggan -->
    <section class="profile-hero-card">
      <div class="profile-identity">
        <div id="profileAvatar" class="profile-avatar" aria-hidden="true">P</div>
        <div>
          <span class="section-tag">Akun Pelanggan</span>
          <h1 id="profileName" class="profile-name">Memuat...</h1>
          <div class="profile-meta-row">
            <span class="font-mono">WhatsApp: <strong id="profilePhone">-</strong></span>
            <span>&bull;</span>
            <span id="profileMemberSince">Terdaftar sejak -</span>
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

      <div id="profileBookingsContainer">
        <div style="text-align: center; padding: 2rem; color: var(--text-muted); font-size: 0.88rem;">
          Memuat riwayat booking Anda...
        </div>
      </div>
    </section>

  </main>

  <footer class="site-footer">
    <div class="footer-bottom">
      <div>&copy; <span id="footerYear"></span> FutsalHub Arena.</div>
      <div>Sistem Reservasi Lapangan Futsal</div>
    </div>
  </footer>

  @vite(['resources/js/profil.js'])
</body>
</html>
