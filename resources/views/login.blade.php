<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login &amp; Daftar - FutsalHub Arena</title>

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
          <span class="brand-tagline">Akun Pelanggan</span>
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

        <div id="headerAuthActions" style="display: flex; align-items: center; gap: 0.5rem;">
          <a href="/login" class="btn-header-login active-login">Login</a>
        </div>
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

  <main class="container auth-page-wrap">
    <div class="auth-card">
      <div style="text-align: center; margin-bottom: 1.35rem;">
        <span class="section-tag">Akses Pelanggan</span>
        <h1 class="auth-title" style="margin-top: 0.25rem;">Masuk atau Daftar Akun</h1>
        <p class="auth-subtitle">Masuk terlebih dahulu untuk mengunci jadwal dan memesan lapangan futsal.</p>
      </div>

      <div id="authReasonAlert" class="auth-alert info" style="display: none;">
        Silakan login atau daftar akun terlebih dahulu sebelum melanjutkan reservasi lapangan.
      </div>

      <div id="authErrorAlert" class="auth-alert error" style="display: none;"></div>

      <div class="auth-tabs" role="tablist">
        <button type="button" id="authTabLogin" class="auth-tab-btn active">
          Login
        </button>
        <button type="button" id="authTabRegister" class="auth-tab-btn">
          Daftar
        </button>
      </div>

      <!-- Form Login -->
      <form id="loginForm" style="display: flex; flex-direction: column; gap: 0.95rem;">
        <div class="control-group">
          <label class="control-label" for="loginPhone">Nomor WhatsApp</label>
          <input type="tel" id="loginPhone" name="phone_number" class="text-input" placeholder="Contoh: 081234567890" required>
        </div>

        <div class="control-group">
          <label class="control-label" for="loginPassword">Password</label>
          <div class="password-input-wrap">
            <input type="password" id="loginPassword" name="password" class="text-input" placeholder="Masukkan password Anda" required>
            <button type="button" class="password-toggle-btn" data-toggle-password="loginPassword" aria-label="Lihat Password" title="Lihat / Sembunyikan Password">
              <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
              </svg>
              <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none;">
                <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>
              </svg>
            </button>
          </div>
        </div>

        <button type="submit" id="btnLoginSubmit" class="btn-primary-brand" style="width: 100%; padding: 0.8rem; margin-top: 0.25rem;">
          Login
        </button>
      </form>

      <!-- Form Daftar -->
      <form id="registerForm" style="display: none; flex-direction: column; gap: 0.95rem;">
        <div class="control-group">
          <label class="control-label" for="regName">Nama Lengkap / Nama Tim</label>
          <input type="text" id="regName" name="name" class="text-input" placeholder="Contoh: Ferry (Spartan FC)" minlength="2" required>
        </div>

        <div class="control-group">
          <label class="control-label" for="regPhone">Nomor WhatsApp Aktif</label>
          <input type="tel" id="regPhone" name="phone_number" class="text-input" placeholder="Contoh: 081234567890" required>
        </div>

        <div class="control-group">
          <label class="control-label" for="regPassword">Password (min. 6 karakter)</label>
          <div class="password-input-wrap">
            <input type="password" id="regPassword" name="password" class="text-input" placeholder="Minimal 6 karakter" minlength="6" required>
            <button type="button" class="password-toggle-btn" data-toggle-password="regPassword" aria-label="Lihat Password" title="Lihat / Sembunyikan Password">
              <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
              </svg>
              <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none;">
                <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>
              </svg>
            </button>
          </div>
        </div>

        <div class="control-group">
          <label class="control-label" for="regPasswordConfirm">Konfirmasi Password</label>
          <div class="password-input-wrap">
            <input type="password" id="regPasswordConfirm" name="password_confirm" class="text-input" placeholder="Ulangi password" minlength="6" required>
            <button type="button" class="password-toggle-btn" data-toggle-password="regPasswordConfirm" aria-label="Lihat Konfirmasi Password" title="Lihat / Sembunyikan Password">
              <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
              </svg>
              <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none;">
                <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>
              </svg>
            </button>
          </div>
        </div>

        <button type="submit" id="btnRegisterSubmit" class="btn-primary-brand" style="width: 100%; padding: 0.8rem; margin-top: 0.25rem;">
          Daftar
        </button>
      </form>
    </div>
  </main>

  <footer class="site-footer">
    <div class="footer-bottom">
      <div>&copy; <span id="footerYear"></span> FutsalHub Arena.</div>
      <div>Sistem Reservasi Lapangan Futsal</div>
    </div>
  </footer>

  @vite(['resources/js/login.js'])
</body>
</html>
