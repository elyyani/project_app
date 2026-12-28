<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FutsalHub Arena - Sewa Lapangan Futsal</title>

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
          <span class="brand-tagline">Booking Lapangan Online</span>
        </div>
      </a>

      <nav class="nav-menu" aria-label="Navigasi utama">
        <a href="#top" class="nav-link-item active" data-nav="top">Beranda</a>
        <a href="#keunggulan" class="nav-link-item" data-nav="keunggulan">Fasilitas</a>
        <a href="#lapangan" class="nav-link-item" data-nav="lapangan">Lapangan</a>
        <a href="#bookingFlowSection" class="nav-link-item" data-nav="bookingFlowSection">Jadwal &amp; Booking</a>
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
      <a href="#top" class="nav-link-item active" data-nav="top" onclick="toggleMobileMenu()">Beranda</a>
      <a href="#keunggulan" class="nav-link-item" data-nav="keunggulan" onclick="toggleMobileMenu()">Fasilitas</a>
      <a href="#lapangan" class="nav-link-item" data-nav="lapangan" onclick="toggleMobileMenu()">Lapangan</a>
      <a href="#bookingFlowSection" class="nav-link-item" data-nav="bookingFlowSection" onclick="toggleMobileMenu()">Jadwal &amp; Booking</a>
      <div id="mobileDrawerAuth"></div>
    </div>
  </header>

  <section class="hero-split-section" id="top">
    <div class="hero-split-inner">
      <div>
        <div class="hero-eyebrow">
          <span>Jl. Ring Road Selatan No. 88, Cabang Utama</span>
        </div>

        <h1 class="hero-title-main">
          Pesan Lapangan Futsal Tanpa Antre dan Bentrok Jadwal.
        </h1>

        <p class="hero-desc-main">
          FutsalHub Arena menyediakan lapangan Vinyl Interlock dan Rumput Sintetis 50mm dengan pemantauan jadwal langsung. Kunci jam main Anda selama 5 menit, bayar lunas via QRIS, dan tunjukkan e-tiket saat tiba di arena.
        </p>

        <div class="hero-actions-row">
          <a href="#bookingFlowSection" class="btn-primary-brand">
            Lihat Jadwal Kosong
          </a>
        </div>
      </div>

      <div class="hero-media-frame">
        <img
          src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=1200&q=80"
          alt="Lapangan futsal indoor FutsalHub Arena"
          class="hero-media-img"
        >
        <div class="hero-media-caption">
          <div>
            <div class="hero-caption-label">Jam Operasional</div>
            <div class="hero-caption-val">08:00 - 24:00 WIB</div>
          </div>
          <div class="status-dot-live">Sistem Aktif</div>
        </div>
      </div>
    </div>

    <div class="venue-specs-strip">
      <div class="venue-specs-inner">
        <div class="venue-spec-cell">
          <span class="venue-spec-label">Pilihan Arena</span>
          <span class="venue-spec-value">Vinyl &amp; Sintetis 50mm</span>
        </div>
        <div class="venue-spec-cell">
          <span class="venue-spec-label">Proteksi Slot</span>
          <span class="venue-spec-value">Kunci Otomatis 5 Menit</span>
        </div>
        <div class="venue-spec-cell">
          <span class="venue-spec-label">Pembayaran</span>
          <span class="venue-spec-value">Langsung Lunas via QRIS</span>
        </div>
        <div class="venue-spec-cell">
          <span class="venue-spec-label">Kapasitas Harian</span>
          <span class="venue-spec-value">16 Slot / Lapangan</span>
        </div>
      </div>
    </div>
  </section>

  <main class="container">

    <section id="keunggulan" class="section-block">
      <div>
        <span class="section-tag">Spesifikasi Arena</span>
        <h2 class="section-heading-display">Standar lapangan dan alur reservasi</h2>
        <p class="section-desc-subtle">
          Dirancang untuk permainan rutin maupun turnamen komunitas dengan jadwal terpantau langsung dari server.
        </p>
      </div>

      <div class="keunggulan-grid">
        <div class="keunggulan-card">
          <span class="keunggulan-number">01</span>
          <h3 class="keunggulan-title">Dua Tipe Permukaan</h3>
          <p class="keunggulan-desc">
            Tersedia lantai Vinyl Interlock anti-slip untuk kontrol bola cepat dan Rumput Sintetis Monofilament 50mm untuk peredam benturan.
          </p>
          <div class="keunggulan-tag-bottom">Standar Turnamen</div>
        </div>

        <div class="keunggulan-card">
          <span class="keunggulan-number">02</span>
          <h3 class="keunggulan-title">Pencahayaan 800 Lux</h3>
          <p class="keunggulan-desc">
            Lampu LED stadium terpasang merata di seluruh area lapangan agar sesi malam hingga pukul 24:00 tetap nyaman tanpa silau.
          </p>
          <div class="keunggulan-tag-bottom">Sesi Siang &amp; Malam</div>
        </div>

        <div class="keunggulan-card">
          <span class="keunggulan-number">03</span>
          <h3 class="keunggulan-title">Fasilitas Pendukung</h3>
          <p class="keunggulan-desc">
            Tersedia ruang bilas, toilet bersih, loker pemain, musholla, kantin minuman, serta area parkir dengan pengawasan CCTV.
          </p>
          <div class="keunggulan-tag-bottom">Area Pemain Lengkap</div>
        </div>

        <div class="keunggulan-card">
          <span class="keunggulan-number">04</span>
          <h3 class="keunggulan-title">Kunci Slot 5 Menit</h3>
          <p class="keunggulan-desc">
            Slot yang Anda klik otomatis dikunci sementara di server selama 300 detik untuk mencegah pesanan ganda oleh pengguna lain.
          </p>
          <div class="keunggulan-tag-bottom">Anti Bentrok Jadwal</div>
        </div>
      </div>
    </section>

    <section id="lapangan" class="section-block">
      <div>
        <span class="section-tag">Daftar Lapangan</span>
        <h2 class="section-heading-display">Pilih jenis lapangan sesuai gaya main tim</h2>
        <p class="section-desc-subtle">
          Tarif dibedakan antara Sesi Siang (08:00 - 15:00) dan Sesi Malam (15:00 - 24:00).
        </p>
      </div>

      <div class="courts-catalog-grid">
        <div class="court-catalog-card">
          <div>
            <div class="court-photo-container">
              <img
                src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=800&q=80"
                alt="Lapangan 1 Vinyl Indoor"
                class="court-photo-img"
              >
              <span class="court-chip-category">Lapangan 01 • Vinyl Indoor</span>
            </div>

            <div class="court-body-content">
              <h3 class="court-title-display">Lapangan 1 (Vinyl Indoor)</h3>

              <div class="court-rate-table">
                <div class="court-rate-cell">
                  <span class="court-rate-session-info">Sesi Siang (08:00 - 15:00)</span>
                  <span class="court-rate-amount">Rp 120.000 / jam</span>
                </div>
                <div class="court-rate-cell">
                  <span class="court-rate-session-info">Sesi Malam (15:00 - 24:00)</span>
                  <span class="court-rate-amount">Rp 160.000 / jam</span>
                </div>
              </div>

              <p class="court-specs-text">
                Lantai Interlocking Polypropylene anti-slip standar kompetisi nasional. Cengkeraman sepatu mantap untuk sprint cepat, pivot, dan operan akurat.
              </p>

              <div class="court-features-list">
                <div class="court-feature-item">
                  <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>
                  <span><strong>Struktur:</strong> Full indoor beratap baja ringan, bebas hujan dan panas matahari.</span>
                </div>
                <div class="court-feature-item">
                  <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>
                  <span><strong>Pencahayaan:</strong> 12 unit LED Sport Stadium 800 Lux merata.</span>
                </div>
                <div class="court-feature-item">
                  <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>
                  <span><strong>Perangkat:</strong> Papan skor digital dan tata suara nirkabel.</span>
                </div>
              </div>
            </div>
          </div>

          <div class="court-action-footer">
            <button type="button" class="btn-primary-brand" style="width: 100%;" onclick="selectCourtDirectly(1); document.getElementById('bookingFlowSection').scrollIntoView({behavior:'smooth'});">
              Pilih Lapangan 1
            </button>
          </div>
        </div>

        <div class="court-catalog-card">
          <div>
            <div class="court-photo-container">
              <img
                src="https://images.unsplash.com/photo-1529900748604-07564a03e7a6?auto=format&fit=crop&w=800&q=80"
                alt="Lapangan 2 Rumput Sintetis"
                class="court-photo-img"
              >
              <span class="court-chip-category">Lapangan 02 • Rumput Sintetis</span>
            </div>

            <div class="court-body-content">
              <h3 class="court-title-display">Lapangan 2 (Rumput Sintetis)</h3>

              <div class="court-rate-table">
                <div class="court-rate-cell">
                  <span class="court-rate-session-info">Sesi Siang (08:00 - 15:00)</span>
                  <span class="court-rate-amount">Rp 130.000 / jam</span>
                </div>
                <div class="court-rate-cell">
                  <span class="court-rate-session-info">Sesi Malam (15:00 - 24:00)</span>
                  <span class="court-rate-amount">Rp 170.000 / jam</span>
                </div>
              </div>

              <p class="court-specs-text">
                Permukaan Rumput Sintetis Monofilament 50mm dengan infill pasir silika dan rubber granules halus. Pantulan bola stabil dan meredam benturan.
              </p>

              <div class="court-features-list">
                <div class="court-feature-item">
                  <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>
                  <span><strong>Karakteristik:</strong> Semi-outdoor dengan sirkulasi udara alami.</span>
                </div>
                <div class="court-feature-item">
                  <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>
                  <span><strong>Pengaman:</strong> Jaring keliling double-mesh setinggi 6 meter.</span>
                </div>
                <div class="court-feature-item">
                  <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>
                  <span><strong>Tribun:</strong> Area duduk penonton tepi lapangan kapasitas 50 orang.</span>
                </div>
              </div>
            </div>
          </div>

          <div class="court-action-footer">
            <button type="button" class="btn-primary-brand" style="width: 100%;" onclick="selectCourtDirectly(2); document.getElementById('bookingFlowSection').scrollIntoView({behavior:'smooth'});">
              Pilih Lapangan 2
            </button>
          </div>
        </div>
      </div>
    </section>

    <section id="bookingFlowSection" class="section-block">
      <div style="margin-bottom: 1.5rem;">
        <span class="section-tag">Jadwal &amp; Ketersediaan</span>
        <h2 class="section-heading-display">Reservasi Lapangan Mandiri</h2>
        <p class="section-desc-subtle">
          Tentukan lapangan, pilih tanggal main, lalu klik slot jam yang tersedia untuk mengunci jadwal selama 5 menit.
        </p>
      </div>

      <div class="steps-nav-bar">
        <div class="step-indicator-pill active" id="stepPill1" onclick="jumpToStep(1)" style="cursor: pointer;">
          <span class="step-circle-num">1</span>
          <span>Pilih Lapangan</span>
        </div>
        <span class="step-sep" aria-hidden="true"></span>
        <div class="step-indicator-pill" id="stepPill2" onclick="jumpToStep(2)" style="cursor: pointer;">
          <span class="step-circle-num">2</span>
          <span>Pilih Tanggal</span>
        </div>
        <span class="step-sep" aria-hidden="true"></span>
        <div class="step-indicator-pill" id="stepPill3" onclick="jumpToStep(3)" style="cursor: pointer;">
          <span class="step-circle-num">3</span>
          <span>Kunci Jam (5 Menit)</span>
        </div>
        <span class="step-sep" aria-hidden="true"></span>
        <div class="step-indicator-pill" id="stepPill4">
          <span class="step-circle-num">4</span>
          <span>Bayar Lunas</span>
        </div>
        <span class="step-sep" aria-hidden="true"></span>
        <div class="step-indicator-pill" id="stepPill5">
          <span class="step-circle-num">5</span>
          <span>Kode Tiket</span>
        </div>
      </div>

      <div id="stepSectionCourt" style="margin-bottom: 1.5rem;" onclick="updateStepPills(1)">
        <label class="control-label" style="margin-bottom: 0.6rem; display: block;">
          Langkah 1: Pilih Lapangan
        </label>

        <div class="court-selection-row">
          <div id="cardCourt1" class="court-toggle-card active" onclick="selectCourtDirectly(1)">
            <div class="court-toggle-header">
              <div>
                <span class="section-tag" style="margin-bottom: 0.15rem;">Lantai Vinyl</span>
                <h4 style="font-family: var(--font-display); font-size: 1.05rem; font-weight: 700; color: var(--text-main);">
                  Lapangan 1 (Vinyl Indoor)
                </h4>
              </div>
              <div class="court-check-circle">
                <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
              </div>
            </div>
            <div style="font-size: 0.83rem; color: var(--text-secondary); line-height: 1.5;">
              Lantai interlocking anti-slip standar turnamen, nyaman untuk kontrol bola dan sprint cepat.
            </div>
            <div style="margin-top: 0.25rem; padding-top: 0.55rem; border-top: 1px solid var(--border-subtle); font-family: var(--font-mono); font-size: 0.78rem; color: var(--brand-text); font-weight: 700;">
              Siang: Rp 120.000 / jam | Malam: Rp 160.000 / jam
            </div>
          </div>

          <div id="cardCourt2" class="court-toggle-card" onclick="selectCourtDirectly(2)">
            <div class="court-toggle-header">
              <div>
                <span class="section-tag" style="margin-bottom: 0.15rem;">Rumput Sintetis</span>
                <h4 style="font-family: var(--font-display); font-size: 1.05rem; font-weight: 700; color: var(--text-main);">
                  Lapangan 2 (Rumput Sintetis)
                </h4>
              </div>
              <div class="court-check-circle">
                <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
              </div>
            </div>
            <div style="font-size: 0.83rem; color: var(--text-secondary); line-height: 1.5;">
              Rumput monofilament 50mm + rubber granules, pantulan stabil dan meredam benturan.
            </div>
            <div style="margin-top: 0.25rem; padding-top: 0.55rem; border-top: 1px solid var(--border-subtle); font-family: var(--font-mono); font-size: 0.78rem; color: var(--brand-text); font-weight: 700;">
              Siang: Rp 130.000 / jam | Malam: Rp 170.000 / jam
            </div>
          </div>
        </div>

        <select id="courtSelect" style="display: none;" onchange="syncCourtCards()">
          <option value="1" data-offpeak="120000" data-peak="160000" data-desc="Lantai vinyl berkualitas standar turnamen, nyaman untuk kontrol bola.">Lapangan 1 (Vinyl Indoor)</option>
          <option value="2" data-offpeak="130000" data-peak="170000" data-desc="Rumput sintetis halus dengan peredam kejut rubber, cocok untuk permainan cepat.">Lapangan 2 (Rumput Sintetis)</option>
        </select>
      </div>

      <div id="stepSectionDate" class="date-selector-container" onclick="updateStepPills(2)">
        <label class="control-label" style="margin-bottom: 0.6rem; display: block;">
          Langkah 2: Pilih Tanggal (7 Hari ke Depan)
        </label>

        <div id="dateButtonsGrid" class="date-buttons-grid"></div>

        <input type="hidden" id="datePicker" value="">
      </div>

      <div id="courtInfo" class="active-court-banner"></div>

      <div id="stepSectionSlot" onclick="updateStepPills(3)">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: 0.5rem;">
          <div>
            <label class="control-label" style="display: block;">
              Langkah 3: Pilih Jam Main (Durasi 1 Jam / Slot)
            </label>
          </div>
          <span style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600;">
            Klik slot berstatus Tersedia untuk mengunci jadwal 5 menit
          </span>
        </div>

        <div id="slotsContainerDynamic">
          <div style="text-align: center; padding: 2.5rem; color: var(--text-muted); background: var(--bg-card); border-radius: var(--radius-md); border: 1px solid var(--border);">
            Memuat jadwal slot lapangan dari server...
          </div>
        </div>
      </div>
    </section>

  </main>

  <!-- MODAL 1: CHECKOUT & KUNCI 5 MENIT -->
  <div id="checkoutModal" class="modal-overlay">
    <div class="modal-box">
      <div class="modal-header">
        <h3>
          <svg class="icon-svg-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/>
          </svg>
          Kunci &amp; Reservasi Jadwal
        </h3>
        <button type="button" class="modal-close-btn" onclick="cancelCurrentLock()" title="Tutup / Batalkan Kunci" aria-label="Tutup">
          <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
          </svg>
        </button>
      </div>

      <div class="modal-body">
        <div style="display: flex; align-items: center; justify-content: space-between; background: var(--bg-subtle); border-radius: var(--radius-sm); padding: 0.5rem 0.85rem; margin-bottom: 1rem; font-size: 0.8rem; border: 1px solid var(--border);">
          <span style="font-weight: 700; color: var(--brand-text);">Langkah 3 dari 5</span>
          <span style="color: var(--text-muted);">Isi Data Pemesan</span>
        </div>

        <div class="lock-banner">
          <div>
            <strong style="color: var(--text-main); font-size: 0.85rem;">Slot Sedang Dikunci Untuk Anda</strong><br>
            <span style="font-size: 0.775rem; color: var(--text-secondary);">Selesaikan pembayaran lunas sebelum waktu habis:</span>
          </div>
          <div id="lockTimerDisplay" class="lock-timer-display">05:00</div>
        </div>

        <div style="font-size: 0.875rem; margin-bottom: 1rem; background: var(--bg-subtle); padding: 0.85rem 1rem; border-radius: var(--radius-md); border: 1px solid var(--border);">
          <div style="margin-bottom: 0.25rem;"><strong>Lapangan:</strong> <span id="modalCourtName" style="color: var(--brand-text); font-weight: 700;">-</span></div>
          <div><strong>Waktu Main:</strong> <span id="modalDateTime" style="font-family: var(--font-mono); font-weight: 700; color: var(--text-main);">-</span></div>
        </div>

        <div class="bill-card">
          <div class="bill-row dp" style="border-top: none; padding-top: 0; margin-top: 0;">
            <span>Total Pembayaran (Lunas 100%)</span>
            <strong id="billTotal" class="font-mono" style="font-size: 1.05rem;">Rp 0</strong>
          </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 0.85rem; margin-bottom: 1.25rem;">
          <div class="control-group">
            <label class="control-label" for="custName">Nama Pemesan / Nama Tim <span style="color: var(--danger-red);">*</span></label>
            <input type="text" id="custName" class="text-input" placeholder="Contoh: Ferry (Spartan FC)" required>
          </div>
          <div class="control-group">
            <label class="control-label" for="custPhone">Nomor WhatsApp Aktif <span style="color: var(--danger-red);">*</span></label>
            <input type="tel" id="custPhone" class="text-input" placeholder="Contoh: 081234567890" required>
          </div>
        </div>

        <div>
          <button type="button" class="btn-primary-brand" onclick="openPaymentModal()" style="width: 100%; padding: 0.8rem;">
            Lanjutkan ke Pembayaran
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- MODAL 2: PEMBAYARAN QRIS LUNAS -->
  <div id="paymentModal" class="modal-overlay">
    <div class="modal-box">
      <div class="modal-header">
        <h3>
          <svg class="icon-svg-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3zM17 17h4v4h-4zM14 20h2"/>
          </svg>
          Pembayaran Lunas via QRIS
        </h3>
        <button type="button" class="modal-close-btn" onclick="closeModal('paymentModal')" title="Tutup" aria-label="Tutup">
          <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
          </svg>
        </button>
      </div>
      <div class="modal-body">
        <div style="display: flex; align-items: center; justify-content: space-between; background: var(--bg-subtle); border-radius: var(--radius-sm); padding: 0.5rem 0.85rem; margin-bottom: 1rem; font-size: 0.8rem; border: 1px solid var(--border);">
          <span style="font-weight: 700; color: var(--brand-text);">Langkah 4 dari 5</span>
          <span style="color: var(--text-muted);">Pembayaran Penuh</span>
        </div>

        <div style="background: var(--brand-soft); border: 1px solid var(--brand-border); border-radius: var(--radius-md); padding: 1rem; text-align: center; margin-bottom: 1.15rem;">
          <div style="font-size: 0.75rem; color: var(--brand-text); font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em;">Total Tagihan (Lunas 100%)</div>
          <div id="payAmountText" class="font-mono" style="font-size: 1.75rem; font-weight: 700; color: var(--brand-text); margin-top: 0.25rem;">Rp 0</div>
          <div style="font-size: 0.775rem; color: var(--text-secondary); margin-top: 0.25rem;">Pembayaran penuh secara online &mdash; tidak ada sisa tagihan di lokasi</div>
        </div>

        <div style="text-align: center; background: #ffffff; padding: 1.35rem 1.15rem; border-radius: var(--radius-md); border: 1px solid var(--border); margin-bottom: 1rem;">
          <div style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; margin-bottom: 0.85rem; background: #fef2f2; border: 1px solid #fecaca; padding: 0.25rem 0.7rem; border-radius: var(--radius-sm);">
            <span style="background: #dc2626; color: #ffffff; font-weight: 800; font-size: 0.72rem; letter-spacing: 0.05em; padding: 0.12rem 0.4rem; border-radius: 3px;">QRIS</span>
            <span style="font-size: 0.78rem; font-weight: 700; color: #991b1b;">Standar Pembayaran Nasional</span>
          </div>

          <div style="display: flex; justify-content: center; margin: 0.4rem 0;">
            <div id="qrisContainer" style="display: inline-flex; align-items: center; justify-content: center; padding: 0.75rem; background: #ffffff; border: 1px solid #e2e8f0; border-radius: var(--radius-md);"></div>
          </div>

          <div style="font-size: 0.76rem; color: #475569; margin-top: 0.7rem; line-height: 1.45;">
            Pindai via aplikasi mobile banking atau e-wallet yang mendukung QRIS.
          </div>
        </div>

        <div>
          <button type="button" id="btnPayConfirm" class="btn-primary-brand" style="width: 100%; padding: 0.8rem;" onclick="confirmPaymentOnline()">
            Konfirmasi
          </button>
        </div>
      </div>
    </div>
  </div>

  <div id="toastContainer" class="toast-container"></div>

  <footer class="site-footer">
    <div class="footer-inner">
      <div class="footer-col">
        <h3>FutsalHub Arena</h3>
        <p>
          Arena futsal single-venue dengan lapangan Vinyl Interlock dan Rumput Sintetis Monofilament 50mm. Pemesanan jadwal langsung secara online dengan penguncian slot 5 menit.
        </p>
        <div style="margin-top: 1rem;">
          <a href="#bookingFlowSection" class="btn-primary-brand">Reservasi Sekarang</a>
        </div>
      </div>
      <div class="footer-col">
        <h3>Lokasi &amp; Jam Buka</h3>
        <p>
          Jl. Ring Road Selatan No. 88, Cabang Utama<br>
          Daerah Istimewa Yogyakarta, Indonesia<br><br>
          <strong>Jam Operasional:</strong> 08:00 - 24:00 WIB (Setiap Hari)<br>
          <strong>Kapasitas:</strong> 16 Slot / Lapangan / Hari
        </p>
      </div>
      <div class="footer-col">
        <h3>Layanan Admin</h3>
        <p>
          Hubungi admin untuk pertanyaan sewa lapangan, jadwal tanding, atau konfirmasi e-tiket:<br><br>
          WhatsApp Admin: <strong>+62 812-3456-7890</strong><br>
          Status Layanan: <strong style="color: var(--accent-green-text);">Online</strong>
        </p>
      </div>
    </div>
    <div class="footer-bottom">
      <div>&copy; <span id="footerYear"></span> FutsalHub Arena.</div>
      <div>Sistem Reservasi Lapangan Futsal</div>
    </div>
  </footer>

  <script src="/js/qrcode.min.js"></script>
  @vite(['resources/js/index.js'])
</body>
</html>
