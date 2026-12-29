<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Tiket Digital - FutsalHub Arena</title>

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
  <style>
    @media print {
      .site-header, .site-footer, .no-print {
        display: none !important;
      }
      body {
        background: #ffffff !important;
        color: #000000 !important;
      }
      .ticket-wrapper {
        border: 2px solid #000000 !important;
        box-shadow: none !important;
        margin: 0 !important;
        max-width: 100% !important;
      }
      .ticket-header {
        background: #f3f4f6 !important;
        color: #000000 !important;
      }
      .ticket-header h2, .ticket-header p {
        color: #000000 !important;
      }
    }
  </style>
</head>
<body>

  <header class="site-header no-print">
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
          <span class="brand-tagline">E-Tiket Digital</span>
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

  <div class="no-print" style="padding: 1.25rem 1.5rem 0; margin-bottom: -1rem; display: flex; justify-content: flex-start;">
    <button
      type="button"
      id="btnTicketBackTop"
      class="btn-secondary-outline"
      onclick="if (document.referrer && document.referrer.includes('/profil')) { window.location.href = '/profil'; } else if (window.history.length > 1 && !document.referrer.includes('/login')) { window.history.back(); } else { window.location.href = '/profil'; }"
      title="Kembali"
      aria-label="Kembali"
      style="width: 40px; height: 40px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: var(--radius-md);"
    >
      <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
      </svg>
    </button>
  </div>

  <main class="container">
    <div id="ticketContainer">
      <div class="ticket-wrapper" style="text-align: center; padding: 3rem 1.5rem;">
        <p style="color: var(--text-muted); font-size: 0.9rem;">Memuat detail e-tiket...</p>
      </div>
    </div>
  </main>

  <footer class="site-footer no-print">
    <div class="footer-bottom">
      <div>&copy; <span id="footerYear"></span> FutsalHub Arena.</div>
      <div>Sistem Reservasi Lapangan Futsal</div>
    </div>
  </footer>

  <script src="/js/qrcode.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
  @vite(['resources/js/tiket.js'])
</body>
</html>
