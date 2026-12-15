<?php
/**
 * login_kasir.php
 * Interface Login Kasir POS - Split Card Editorial (Tailwind CSS, Frontend Only)
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Kasir - <?= htmlspecialchars(VENUE_NAME) ?></title>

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
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;0,9..144,700;1,9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            serif: ['"Fraunces"', 'Georgia', 'serif']
          }
        }
      }
    };
  </script>
</head>
<body class="min-h-screen flex flex-col font-sans bg-[#f6f5f1] text-[#131614] dark:bg-[#0d100e] dark:text-[#f1f3f1] antialiased transition-colors duration-200">

  <!-- Top Bar Minimalis (Mirip Referensi) -->
  <header class="w-full px-5 py-4 sm:px-8">
    <div class="mx-auto flex max-w-7xl items-center justify-between">
      <a href="index.php" class="flex items-center gap-2.5 group" aria-label="Beranda FutsalHub Arena">
        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#166534] text-white dark:bg-[#22c55e] dark:text-[#07140b] shadow-sm">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="2" y="4" width="20" height="16" rx="2"/>
            <line x1="12" y1="4" x2="12" y2="20"/>
            <circle cx="12" cy="12" r="3"/>
          </svg>
        </div>
        <div>
          <div class="text-sm font-bold leading-tight text-[#131614] dark:text-[#f1f3f1]">
            <?= htmlspecialchars(VENUE_NAME) ?>
          </div>
          <div class="text-[10px] font-bold uppercase tracking-widest text-[#15803d] dark:text-[#4ade80]">
            POS Kasir • Single-Venue
          </div>
        </div>
      </a>

      <div class="flex items-center gap-2.5">
        <button
          type="button"
          id="themeToggleBtn"
          onclick="toggleTheme()"
          title="Ganti Tema"
          aria-label="Ganti Tema"
          class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#dcd8ce] bg-white text-[#454b47] shadow-sm hover:border-[#c4beb2] hover:text-[#131614] dark:border-[#282f2a] dark:bg-[#171b18] dark:text-[#c0c6c1] dark:hover:border-[#39433c] dark:hover:text-white transition"
        >
          <svg id="themeIconSun" class="hidden h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
          </svg>
          <svg id="themeIconMoon" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
          </svg>
        </button>

        <a
          href="index.php"
          class="inline-flex items-center gap-1.5 rounded-full border border-[#dcd8ce] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#131614] shadow-sm hover:border-[#c4beb2] hover:bg-[#eeece6] dark:border-[#282f2a] dark:bg-[#171b18] dark:text-[#f1f3f1] dark:hover:bg-[#1e231f] transition"
        >
          <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
            <polyline points="15 18 9 12 15 6"/>
          </svg>
          Kembali
        </a>
      </div>
    </div>
  </header>

  <!-- Split Card Login di Tengah -->
  <main class="flex flex-1 items-center justify-center px-4 py-6 sm:px-6">
    <div class="grid w-full max-w-[920px] grid-cols-1 overflow-hidden rounded-2xl border border-[#dcd8ce] bg-white shadow-[0_20px_50px_rgba(19,22,20,0.08)] dark:border-[#282f2a] dark:bg-[#171b18] dark:shadow-[0_20px_50px_rgba(0,0,0,0.45)] md:grid-cols-2">

      <!-- Panel Kiri: Visual Gelap Editorial -->
      <div class="relative flex min-h-[300px] flex-col justify-between overflow-hidden bg-[#131614] p-8 text-white sm:p-10 md:min-h-[520px]">
        <!-- Background Foto Lapangan -->
                <!-- Background Foto Lapangan -->
        <img
          src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=1200&q=80"
          alt="Lapangan <?= htmlspecialchars(VENUE_NAME) ?>"
          class="absolute inset-0 h-full w-full object-cover object-right"
        >
        <!-- Overlay Gradient Gelap (lebih tipis di atas agar bola & rumput terlihat, gelap di bawah untuk teks) -->
        <div class="absolute inset-0 bg-gradient-to-t from-[#0d100e]/95 via-[#0d100e]/60 to-[#0d100e]/25"></div>
    
        <!-- Konten Atas -->
        <div class="relative z-10 flex items-center gap-2">
          <span class="h-2 w-2 rounded-full bg-[#22c55e]"></span>
          <span class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#4ade80]">
            <?= htmlspecialchars(VENUE_NAME) ?> • MEJA DEPAN
          </span>
        </div>

        <!-- Konten Tengah -->
        <div class="relative z-10 my-8">
          <h2 class="font-serif text-3xl font-semibold leading-[1.15] tracking-tight text-white sm:text-4xl">
            Kelola arena,<br>
            bebas <span class="italic text-[#4ade80]">bentrok jadwal.</span>
          </h2>
          <p class="mt-4 max-w-sm text-sm leading-relaxed text-[#c0c6c1]">
            Portal operasional kasir untuk validasi kode e-tiket, pelunasan sisa DP 50%, dan pencatatan reservasi walk-in secara real-time.
          </p>
        </div>

        <!-- Konten Bawah -->
        <div class="relative z-10 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-medium text-[#8a938c]">
          <span>Lapangan 1 Vinyl</span>
          <span>&bull;</span>
          <span>Lapangan 2 Sintetis</span>
          <span>&bull;</span>
          <span>08:00 - 24:00</span>
        </div>
      </div>

      <!-- Panel Kanan: Form Login -->
      <div class="flex flex-col justify-center bg-white p-8 dark:bg-[#171b18] sm:p-10 md:p-11">

        <h1 class="font-serif text-2xl font-bold tracking-tight text-[#131614] dark:text-[#f1f3f1] sm:text-[26px]">
          Selamat Datang Kembali
        </h1>
        <p class="mt-1.5 text-xs leading-relaxed text-[#6c736e] dark:text-[#8a938c] sm:text-sm">
          Masukkan username dan kata sandi staf untuk membuka dasbor kasir POS.
        </p>

        <!-- Alert Error (UI Preview) -->
        <div
          id="loginAlert"
          role="alert"
          class="mt-4 hidden items-center gap-2 rounded-lg border border-[#fecaca] bg-[#fef2f2] px-3 py-2.5 text-xs font-semibold text-[#b91c1c] dark:border-[#ef4444]/30 dark:bg-[#ef4444]/10 dark:text-[#f87171]"
        >
          <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
          </svg>
          <span id="loginAlertText">Username atau kata sandi salah.</span>
        </div>

        <form id="loginForm" method="POST" action="" novalidate class="mt-6 space-y-4">

          <!-- Username -->
          <div>
            <label for="username" class="mb-1.5 block text-xs font-bold text-[#131614] dark:text-[#c0c6c1]">
              Username Kasir <span class="text-[#dc2626]">*</span>
            </label>
            <input
              type="text"
              id="username"
              name="username"
              placeholder="Contoh: kasir_sore"
              autocomplete="username"
              required
              class="w-full rounded-lg border border-[#dcd8ce] bg-[#f6f5f1]/50 px-3.5 py-2.5 text-sm text-[#131614] placeholder-[#8a938c] outline-none transition focus:border-[#166534] focus:bg-white focus:ring-2 focus:ring-[#166534]/15 dark:border-[#282f2a] dark:bg-[#1e231f] dark:text-[#f1f3f1] dark:placeholder-[#6c736e] dark:focus:border-[#22c55e] dark:focus:ring-[#22c55e]/15"
            >
          </div>

          <!-- Kata Sandi -->
          <div>
            <div class="mb-1.5 flex items-center justify-between">
              <label for="password" class="block text-xs font-bold text-[#131614] dark:text-[#c0c6c1]">
                Kata Sandi <span class="text-[#dc2626]">*</span>
              </label>
              <span class="text-[11px] font-semibold text-[#15803d] dark:text-[#4ade80]">
                Hubungi Admin jika lupa
              </span>
            </div>
            <div class="relative flex items-center">
              <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan kata sandi akun"
                autocomplete="current-password"
                required
                class="w-full rounded-lg border border-[#dcd8ce] bg-[#f6f5f1]/50 py-2.5 pl-3.5 pr-10 text-sm text-[#131614] placeholder-[#8a938c] outline-none transition focus:border-[#166534] focus:bg-white focus:ring-2 focus:ring-[#166534]/15 dark:border-[#282f2a] dark:bg-[#1e231f] dark:text-[#f1f3f1] dark:placeholder-[#6c736e] dark:focus:border-[#22c55e] dark:focus:ring-[#22c55e]/15"
              >
              <button
                type="button"
                onclick="togglePasswordVisibility()"
                title="Tampilkan / Sembunyikan Kata Sandi"
                aria-label="Tampilkan / Sembunyikan Kata Sandi"
                class="absolute right-2.5 rounded p-1 text-[#6c736e] hover:text-[#131614] dark:text-[#8a938c] dark:hover:text-[#f1f3f1] transition"
              >
                <svg id="eyeIconShow" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                </svg>
                <svg id="eyeIconHide" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/>
                  <line x1="1" y1="1" x2="23" y2="23"/>
                </svg>
              </button>
            </div>
          </div>

          <!-- Checkbox Ingat Saya -->
          <div class="flex items-center gap-2 pt-0.5">
            <input
              type="checkbox"
              id="rememberMe"
              name="remember_me"
              class="h-4 w-4 rounded border-[#dcd8ce] text-[#166534] accent-[#166534] focus:ring-[#166534] dark:border-[#282f2a] dark:accent-[#22c55e]"
            >
            <label for="rememberMe" class="text-xs font-medium text-[#454b47] dark:text-[#c0c6c1] select-none cursor-pointer">
              Ingat sesi di perangkat ini
            </label>
          </div>

          <!-- Tombol Masuk -->
          <button
            type="submit"
            id="btnLoginSubmit"
            class="mt-2 w-full rounded-lg bg-[#166534] px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#14532d] active:scale-[0.99] dark:bg-[#22c55e] dark:text-[#07140b] dark:hover:bg-[#16a34a]"
          >
            Masuk ke Dasbor Kasir
          </button>

        </form>

        <p class="mt-6 text-center text-xs text-[#6c736e] dark:text-[#8a938c]">
          Area khusus petugas operasional &bull; <span class="font-semibold text-[#131614] dark:text-[#f1f3f1]"><?= htmlspecialchars(VENUE_NAME) ?></span>
        </p>

      </div>

    </div>
  </main>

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
        if (sun) sun.classList.remove('hidden');
        if (moon) moon.classList.add('hidden');
      } else {
        if (sun) sun.classList.add('hidden');
        if (moon) moon.classList.remove('hidden');
      }
    }

    function togglePasswordVisibility() {
      const pwdInput = document.getElementById('password');
      const showIcon = document.getElementById('eyeIconShow');
      const hideIcon = document.getElementById('eyeIconHide');
      if (!pwdInput) return;

      if (pwdInput.type === 'password') {
        pwdInput.type = 'text';
        if (showIcon) showIcon.classList.add('hidden');
        if (hideIcon) hideIcon.classList.remove('hidden');
      } else {
        pwdInput.type = 'password';
        if (showIcon) showIcon.classList.remove('hidden');
        if (hideIcon) hideIcon.classList.add('hidden');
      }
    }

    // Simulasi validasi UI sementara (hapus saat backend PHP dipasang)
    document.getElementById('loginForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const username = document.getElementById('username').value.trim();
      const password = document.getElementById('password').value;
      const alertBox = document.getElementById('loginAlert');
      const alertText = document.getElementById('loginAlertText');

      if (!username || !password) {
        alertText.textContent = 'Username dan kata sandi wajib diisi.';
        alertBox.classList.remove('hidden');
        alertBox.classList.add('flex');
        return;
      }

      alertBox.classList.add('hidden');
      alertBox.classList.remove('flex');
      alert('UI Split-Card Login siap! Tahap selanjutnya tinggal disambungkan ke backend PHP.');
    });

    document.addEventListener('DOMContentLoaded', () => {
      const currentTheme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
      syncThemeIcons(currentTheme);
    });
  </script>
</body>
</html>