<?php
/**
 * index.php
 * Customer Booking Portal - FutsalHub Arena
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/BookingEngine.php';

$engine = new BookingEngine();
$courts = $engine->getCourts();
$today = date('Y-m-d');
$maxDate = date('Y-m-d', strtotime('+6 days'));

// Data 7 Hari ke Depan (1 Tanggal 1 Button)
$daysAhead = [];
$namaHariIndo = [
    'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
];
$namaBulanIndo = [
    1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
    7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
];

for ($i = 0; $i < 7; $i++) {
    $time = strtotime("+{$i} days");
    $dVal = date('Y-m-d', $time);
    $dEng = date('l', $time);
    $dIndo = $namaHariIndo[$dEng] ?? $dEng;
    $dNum = date('j', $time);
    $mNum = (int)date('n', $time);
    $mIndo = $namaBulanIndo[$mNum] ?? date('M', $time);

    $daysAhead[] = [
        'date' => $dVal,
        'dayLabel' => ($i === 0) ? 'Hari Ini' : (($i === 1) ? 'Besok' : $dIndo),
        'dateLabel' => "{$dNum} {$mIndo}",
        'isToday' => ($i === 0)
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars(VENUE_NAME) ?> - Sewa Lapangan Futsal</title>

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
          <span class="brand-tagline">Booking Lapangan &amp; POS</span>
        </div>
      </a>

      <nav class="nav-menu" aria-label="Navigasi utama">
        <a href="#top" class="nav-link-item active" data-nav="top">Beranda</a>
        <a href="#keunggulan" class="nav-link-item" data-nav="keunggulan">Fasilitas</a>
        <a href="#lapangan" class="nav-link-item" data-nav="lapangan">Lapangan</a>
        <a href="#bookingFlowSection" class="nav-link-item" data-nav="bookingFlowSection">Jadwal &amp; Booking</a>
        <a href="riwayat.php" class="nav-link-item" data-nav="riwayat">
          <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="11" cy="11" r="7"/><path d="M21 21l-4.35-4.35"/>
          </svg>
          Cek Booking
        </a>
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
      </div>
    </div>

    <div id="mobileDrawer" class="mobile-drawer">
      <a href="#top" class="nav-link-item active" data-nav="top" onclick="toggleMobileMenu()">Beranda</a>
      <a href="#keunggulan" class="nav-link-item" data-nav="keunggulan" onclick="toggleMobileMenu()">Fasilitas</a>
      <a href="#lapangan" class="nav-link-item" data-nav="lapangan" onclick="toggleMobileMenu()">Lapangan</a>
      <a href="#bookingFlowSection" class="nav-link-item" data-nav="bookingFlowSection" onclick="toggleMobileMenu()">Jadwal &amp; Booking</a>
      <a href="riwayat.php" class="nav-link-item" data-nav="riwayat">Cek Booking</a>
    </div>
  </header>

  <section class="hero-split-section" id="top">
    <div class="hero-split-inner">
      <div>
        <div class="hero-eyebrow">
          <span><?= htmlspecialchars(VENUE_LOCATION) ?></span>
        </div>

        <h1 class="hero-title-main">
          Pesan Lapangan Futsal Tanpa Antre dan Bentrok Jadwal.
        </h1>

        <p class="hero-desc-main">
          <?= htmlspecialchars(VENUE_NAME) ?> menyediakan lapangan Vinyl Interlock dan Rumput Sintetis 50mm dengan pemantauan jadwal langsung. Kunci jam main Anda selama 5 menit, bayar uang muka 50% via QRIS, dan tunjukkan kode booking saat tiba di kasir.
        </p>

        <div class="hero-actions-row">
          <a href="#bookingFlowSection" class="btn-primary-brand">
            Lihat Jadwal Kosong
          </a>
          <a href="riwayat.php" class="btn-secondary-outline">
            Cek Status Booking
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
          <span class="venue-spec-label">Pembayaran Awal</span>
          <span class="venue-spec-value">Uang Muka DP 50% QRIS</span>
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
          <span>Bayar DP 50%</span>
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
          <?php foreach ($courts as $c): ?>
            <option value="<?= $c['id'] ?>" data-offpeak="<?= $c['off_peak_rate'] ?>" data-peak="<?= $c['peak_rate'] ?>" data-desc="<?= htmlspecialchars($c['description'] ?? '') ?>">
              <?= htmlspecialchars($c['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div id="stepSectionDate" class="date-selector-container" onclick="updateStepPills(2)">
        <label class="control-label" style="margin-bottom: 0.6rem; display: block;">
          Langkah 2: Pilih Tanggal (7 Hari ke Depan)
        </label>

        <div class="date-buttons-grid">
          <?php foreach ($daysAhead as $d): ?>
            <button
              type="button"
              class="date-select-btn <?= $d['isToday'] ? 'active' : '' ?>"
              data-date="<?= $d['date'] ?>"
              onclick="selectDateDirectly('<?= $d['date'] ?>', this)"
            >
              <span class="date-btn-day"><?= htmlspecialchars($d['dayLabel']) ?></span>
              <span class="date-btn-num"><?= htmlspecialchars($d['dateLabel']) ?></span>
              <span class="date-btn-avail" id="avail-<?= $d['date'] ?>">16 Slot</span>
            </button>
          <?php endforeach; ?>
        </div>

        <input type="hidden" id="datePicker" value="<?= $today ?>">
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
            <span style="font-size: 0.775rem; color: var(--text-secondary);">Selesaikan pembayaran DP 50% sebelum waktu habis:</span>
          </div>
          <div id="lockTimerDisplay" class="lock-timer-display">05:00</div>
        </div>

        <div style="font-size: 0.875rem; margin-bottom: 1rem; background: var(--bg-subtle); padding: 0.85rem 1rem; border-radius: var(--radius-md); border: 1px solid var(--border);">
          <div style="margin-bottom: 0.25rem;"><strong>Lapangan:</strong> <span id="modalCourtName" style="color: var(--brand-text); font-weight: 700;">-</span></div>
          <div><strong>Waktu Main:</strong> <span id="modalDateTime" style="font-family: var(--font-mono); font-weight: 700; color: var(--text-main);">-</span></div>
        </div>

        <div class="bill-card">
          <div class="bill-row">
            <span>Total Tarif Sewa Lapangan</span>
            <strong id="billTotal" class="font-mono">Rp 0</strong>
          </div>
          <div class="bill-row dp">
            <span>Wajib Uang Muka (DP 50% Online)</span>
            <strong id="billDP" class="font-mono" style="font-size: 1.05rem;">Rp 0</strong>
          </div>
          <div class="bill-row" style="color: var(--text-muted); font-size: 0.82rem;">
            <span>Sisa 50% Dilunasi di Kasir</span>
            <strong id="billRemaining" class="font-mono">Rp 0</strong>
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
            Lanjutkan ke Pembayaran DP 50%
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- MODAL 2: PEMBAYARAN QRIS DP 50% -->
  <div id="paymentModal" class="modal-overlay">
    <div class="modal-box">
      <div class="modal-header">
        <h3>
          <svg class="icon-svg-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3zM17 17h4v4h-4zM14 20h2"/>
          </svg>
          Pembayaran DP 50% via QRIS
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
          <span style="color: var(--text-muted);">Pembayaran Uang Muka</span>
        </div>

        <div style="background: var(--brand-soft); border: 1px solid var(--brand-border); border-radius: var(--radius-md); padding: 1rem; text-align: center; margin-bottom: 1.15rem;">
          <div style="font-size: 0.75rem; color: var(--brand-text); font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em;">Tagihan Uang Muka (DP 50%)</div>
          <div id="payAmountText" class="font-mono" style="font-size: 1.75rem; font-weight: 700; color: var(--brand-text); margin-top: 0.25rem;">Rp 0</div>
          <div style="font-size: 0.775rem; color: var(--text-secondary); margin-top: 0.25rem;">Sisa 50% dilunasi langsung di kasir saat kedatangan</div>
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
            Konfirmasi Pembayaran DP 50%
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- MODAL 3: TIKET BERHASIL TERBIT -->
  <div id="ticketSuccessModal" class="modal-overlay">
    <div class="modal-box" style="max-width: 490px;">
      <div class="modal-header">
        <h3 style="color: var(--accent-green-text);">
          <svg class="icon-svg-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
            <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
          </svg>
          Booking Berhasil Dikonfirmasi
        </h3>
        <button type="button" class="modal-close-btn" onclick="finishAndReload()" title="Tutup" aria-label="Tutup">
          <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
          </svg>
        </button>
      </div>
      <div class="modal-body">
        <div style="display: flex; align-items: center; justify-content: space-between; background: var(--accent-green-bg); border-radius: var(--radius-sm); padding: 0.5rem 0.85rem; margin-bottom: 1rem; font-size: 0.8rem; border: 1px solid var(--accent-green-border);">
          <span style="font-weight: 700; color: var(--accent-green-text);">Langkah 5 dari 5: Selesai</span>
          <span style="color: var(--accent-green-text);">E-Tiket Tersimpan di Server</span>
        </div>

        <div style="background: var(--brand-soft); border: 1px dashed var(--brand-border); border-radius: var(--radius-md); padding: 1.15rem 1rem; text-align: center; margin-bottom: 1.1rem;">
          <div style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--brand-text); font-weight: 700;">
            Kode Booking Resmi Anda
          </div>
          <div style="margin: 0.5rem 0 0; overflow-x: auto;">
            <div id="revealedTicketCode" class="font-mono" style="font-size: 1.5rem; font-weight: 700; color: var(--text-main); letter-spacing: 0.06em; white-space: nowrap; display: inline-block;">-</div>
          </div>
        </div>

        <div style="background: var(--bg-subtle); border: 1px solid var(--border); border-radius: var(--radius-md); padding: 1rem; margin-bottom: 1rem; font-size: 0.85rem; display: flex; flex-direction: column; gap: 0.6rem;">
          <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border); padding-bottom: 0.45rem;">
            <span style="color: var(--text-muted); font-size: 0.8rem;">Nama Pemesan</span>
            <strong id="revealedName" style="color: var(--text-main);">-</strong>
          </div>

          <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border); padding-bottom: 0.45rem;">
            <span style="color: var(--text-muted); font-size: 0.8rem;">Lapangan &amp; Waktu</span>
            <strong id="revealedSchedule" style="color: var(--text-main); text-align: right;">-</strong>
          </div>

          <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border); padding-bottom: 0.45rem;">
            <span style="color: var(--text-muted); font-size: 0.8rem;">Metode Uang Muka</span>
            <span class="status-badge-settled">QRIS Terverifikasi</span>
          </div>

          <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 0.15rem;">
            <div>
              <div style="color: var(--text-muted); font-size: 0.8rem;">Sisa Pelunasan di Kasir</div>
              <div style="font-size: 0.72rem; color: var(--text-muted);">Dibayar saat tiba di arena</div>
            </div>
            <strong id="revealedRemaining" class="font-mono" style="color: var(--warning-amber-text); font-size: 1.1rem; font-weight: 700;">Rp 0</strong>
          </div>
        </div>

        <div style="text-align: center; color: var(--text-secondary); font-size: 0.78rem; line-height: 1.5; padding: 0.65rem 0.85rem; background: var(--bg-card); border-radius: var(--radius-sm); border: 1px solid var(--border);">
          Simpan atau tangkap layar kode booking ini untuk ditunjukkan kepada kasir saat kedatangan di arena.
        </div>
      </div>
    </div>
  </div>

  <div id="toastContainer" class="toast-container"></div>

  <footer class="site-footer">
    <div class="footer-inner">
      <div class="footer-col">
        <h3><?= htmlspecialchars(VENUE_NAME) ?></h3>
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
          <?= htmlspecialchars(VENUE_LOCATION) ?><br>
          Daerah Istimewa Yogyakarta, Indonesia<br><br>
          <strong>Jam Operasional:</strong> 08:00 - 24:00 WIB (Setiap Hari)<br>
          <strong>Kapasitas:</strong> 16 Slot / Lapangan / Hari
        </p>
      </div>
      <div class="footer-col">
        <h3>Layanan Admin</h3>
        <p>
          Hubungi admin untuk pertanyaan sewa lapangan, jadwal tanding, atau konfirmasi e-tiket:<br><br>
          WhatsApp Admin: <strong><?= htmlspecialchars(ADMIN_WHATSAPP_DISPLAY) ?></strong><br>
          Status Layanan: <strong style="color: var(--accent-green-text);">Online</strong>
        </p>
      </div>
    </div>
    <div class="footer-bottom">
      <div>&copy; <?= date('Y') ?> <?= htmlspecialchars(VENUE_NAME) ?>.</div>
      <div>Sistem Reservasi Lapangan Futsal</div>
    </div>
  </footer>

  <script src="js/qrcode.min.js"></script>
  <script>
    let clientToken = localStorage.getItem('futsal_client_token');
    if (!clientToken) {
      clientToken = 'usr_' + Math.random().toString(36).substring(2, 10);
      localStorage.setItem('futsal_client_token', clientToken);
    }

    let currentLock = null;
    let countdownTimer = null;
    let lastGeneratedBookingCode = '';
    let currentPaymentMethod = 'QRIS';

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

    let isManualNavClick = false;
    const navSections = ['top', 'keunggulan', 'lapangan', 'bookingFlowSection'];

    function setActiveNav(targetNav) {
      document.querySelectorAll('.site-header .nav-link-item').forEach(link => {
        if (link.getAttribute('data-nav') === targetNav) {
          link.classList.add('active');
        } else {
          link.classList.remove('active');
        }
      });
    }

    function updateActiveNavOnScroll() {
      if (isManualNavClick) return;
      const scrollPos = window.scrollY + 140;

      if ((window.innerHeight + window.scrollY) >= (document.documentElement.scrollHeight - 60)) {
        setActiveNav('bookingFlowSection');
        return;
      }

      let currentSection = 'top';
      for (let i = 0; i < navSections.length; i++) {
        const el = document.getElementById(navSections[i]);
        if (el && scrollPos >= el.offsetTop) {
          currentSection = navSections[i];
        }
      }
      setActiveNav(currentSection);
    }

    function initNavScrollSpy() {
      document.querySelectorAll('.site-header a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function() {
          const targetNav = this.getAttribute('data-nav');
          if (targetNav) {
            setActiveNav(targetNav);
            isManualNavClick = true;
            setTimeout(() => { isManualNavClick = false; }, 850);
          }
        });
      });

      window.addEventListener('scroll', () => {
        requestAnimationFrame(updateActiveNavOnScroll);
      }, { passive: true });

      updateActiveNavOnScroll();
    }

    document.addEventListener('DOMContentLoaded', () => {
      const currentTheme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
      syncThemeIcons(currentTheme);

      initNavScrollSpy();
      initStepScrollSpy();
      syncCourtCards();
      loadSchedule();
      loadDaysAvailability();

      setInterval(loadSchedule, 4000);
      setInterval(loadDaysAvailability, 8000);

      document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', (e) => {
          if (e.target === overlay) {
            if (overlay.id === 'checkoutModal') {
              cancelCurrentLock();
            } else {
              overlay.classList.remove('active');
            }
          }
        });
      });

      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
          document.querySelectorAll('.modal-overlay.active').forEach(modal => {
            if (modal.id === 'checkoutModal') {
              cancelCurrentLock();
            } else {
              modal.classList.remove('active');
            }
          });
        }
      });
    });

    function showToast(message, type = 'info') {
      const container = document.getElementById('toastContainer');
      const toast = document.createElement('div');
      toast.className = `toast toast-${type}`;
      toast.textContent = message;
      container.appendChild(toast);
      setTimeout(() => toast.remove(), 4000);
    }

    function closeModal(modalId) {
      const modal = document.getElementById(modalId);
      if (modal) modal.classList.remove('active');
    }

    function jumpToStep(step) {
      updateStepPills(step);
      if (step === 1) {
        const el = document.getElementById('stepSectionCourt');
        if (el) el.scrollIntoView({ behavior: 'smooth', block: 'center' });
      } else if (step === 2) {
        const el = document.getElementById('stepSectionDate');
        if (el) el.scrollIntoView({ behavior: 'smooth', block: 'center' });
      } else if (step === 3) {
        const el = document.getElementById('stepSectionSlot');
        if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }

    function selectCourtDirectly(courtId) {
      const select = document.getElementById('courtSelect');
      select.value = courtId;
      syncCourtCards();
      loadSchedule();
      loadDaysAvailability();
      updateStepPills(1);
    }

    function selectDateDirectly(dateStr, btnElement) {
      document.getElementById('datePicker').value = dateStr;
      document.querySelectorAll('.date-select-btn').forEach(b => b.classList.remove('active'));
      if (btnElement) btnElement.classList.add('active');
      loadSchedule();
      updateStepPills(2);
    }

    function syncCourtCards() {
      const select = document.getElementById('courtSelect');
      const val = parseInt(select.value);
      const card1 = document.getElementById('cardCourt1');
      const card2 = document.getElementById('cardCourt2');

      if (card1 && card2) {
        if (val === 1) {
          card1.classList.add('active');
          card2.classList.remove('active');
        } else {
          card2.classList.add('active');
          card1.classList.remove('active');
        }
      }
      updateCourtInfo();
    }

    function updateCourtInfo() {
      const select = document.getElementById('courtSelect');
      const opt = select.options[select.selectedIndex];
      if (!opt) return;

      const desc = opt.getAttribute('data-desc');
      const offPeak = parseInt(opt.getAttribute('data-offpeak')).toLocaleString('id-ID');
      const peak = parseInt(opt.getAttribute('data-peak')).toLocaleString('id-ID');

      document.getElementById('courtInfo').innerHTML = `
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
          <div>
            <div style="font-family: var(--font-display); font-size: 1rem; font-weight: 700; color: var(--text-main);">${opt.text}</div>
            <div style="font-size: 0.82rem; color: var(--text-muted); margin-top: 2px;">${desc}</div>
          </div>
          <div style="font-family: var(--font-mono); font-size: 0.78rem; background: var(--bg-subtle); padding: 0.45rem 0.85rem; border-radius: var(--radius-sm); border: 1px solid var(--border); font-weight: 600; color: var(--text-secondary);">
            Siang: <strong style="color: var(--text-main);">Rp ${offPeak}</strong> | Malam: <strong style="color: var(--text-main);">Rp ${peak}</strong>
          </div>
        </div>
      `;
    }

    async function loadDaysAvailability() {
      const courtId = document.getElementById('courtSelect').value;
      const dateButtons = document.querySelectorAll('.date-select-btn');
      const dates = Array.from(dateButtons).map(b => b.getAttribute('data-date')).filter(Boolean);
      if (dates.length === 0) return;

      try {
        const res = await fetch(`api.php?action=get_days_summary&court_id=${courtId}&dates=${dates.join(',')}`);
        const result = await res.json();
        if (result.success && result.data) {
          for (const d of dates) {
            const el = document.getElementById(`avail-${d}`);
            if (el && result.data[d]) {
              const av = result.data[d].available;
              el.innerText = `${av} Slot`;
              if (av === 0) {
                el.innerText = 'Penuh';
                el.style.color = 'var(--danger-red-text)';
                el.style.background = 'var(--danger-red-bg)';
                el.style.borderColor = 'var(--danger-red-border)';
              } else {
                el.style.color = '';
                el.style.background = '';
                el.style.borderColor = '';
              }
            }
          }
        }
      } catch (e) {
        console.warn("Gagal memuat ketersediaan slot:", e);
      }
    }

    async function loadSchedule() {
      const courtId = document.getElementById('courtSelect').value;
      const date = document.getElementById('datePicker').value;

      try {
        const res = await fetch(`api.php?action=get_schedule&court_id=${courtId}&date=${date}`);
        const result = await res.json();
        if (result.success) {
          renderSlots(result.data.slots, courtId, date);
        }
      } catch (e) {
        console.error("Gagal memuat jadwal:", e);
      }
    }

    function renderSlots(slots, courtId, date) {
      const container = document.getElementById('slotsContainerDynamic');
      container.innerHTML = `
        <div class="session-group">
          <div class="session-header-bar">
            <div class="session-title">
              <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
              </svg>
              Sesi Siang (08:00 - 15:00)
            </div>
            <div class="session-rate-badge">Tarif Reguler Siang</div>
          </div>
          <div class="slots-grid" id="gridDaySlots"></div>
        </div>

        <div class="session-group">
          <div class="session-header-bar">
            <div class="session-title">
              <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
              </svg>
              Sesi Malam (15:00 - 24:00)
            </div>
            <div class="session-rate-badge">Tarif Malam + Lampu LED Stadium</div>
          </div>
          <div class="slots-grid" id="gridNightSlots"></div>
        </div>
      `;

      const gridDay = document.getElementById('gridDaySlots');
      const gridNight = document.getElementById('gridNightSlots');

      slots.forEach(slot => {
        const card = createSlotElement(slot, courtId, date);
        if (slot.hour < 15) {
          gridDay.appendChild(card);
        } else {
          gridNight.appendChild(card);
        }
      });
    }

    function createSlotElement(slot, courtId, date) {
      const card = document.createElement('div');
      card.className = `slot-card ${slot.status.toLowerCase()}`;

      if (slot.status === 'AVAILABLE') {
        card.innerHTML = `
          <div class="slot-time">${slot.timeLabel}</div>
          <div class="slot-price">Rp ${slot.price.toLocaleString('id-ID')}</div>
          <div class="slot-status-text" style="color: var(--accent-green-text);">Tersedia</div>
        `;
        card.onclick = () => requestLock(courtId, date, slot.hour);
      } else if (slot.status === 'LOCKED') {
        const isMine = (currentLock && currentLock.hour === slot.hour && currentLock.courtId === parseInt(courtId));
        card.innerHTML = `
          <div class="slot-time">${slot.timeLabel}</div>
          <div class="slot-status-text" style="color: var(--warning-amber-text);">
            ${isMine ? 'Dikunci Anda' : 'Diproses Tamu'}
          </div>
          <div class="slot-countdown">${slot.lock.remainingSeconds} dtk</div>
        `;
        if (isMine) {
          card.style.borderColor = 'var(--brand-primary)';
          card.onclick = () => openCheckoutModal(currentLock);
        } else {
          card.onclick = () => showToast(`Slot jam ${slot.timeLabel} sedang dikunci oleh pengunjung lain selama 5 menit.`, 'warning');
        }
      } else if (slot.status === 'BOOKED') {
        card.innerHTML = `
          <div class="slot-time">${slot.timeLabel}</div>
          <div class="slot-price" style="text-decoration: line-through; opacity: 0.6;">Rp ${slot.price.toLocaleString('id-ID')}</div>
          <div class="slot-status-text" style="color: var(--danger-red-text);">Terisi (${slot.booking.customer})</div>
        `;
        card.onclick = () => showToast(`Slot jam ${slot.timeLabel} telah dibooking oleh ${slot.booking.customer}.`, 'error');
      }

      return card;
    }

    async function requestLock(courtId, date, hour) {
      try {
        const fd = new FormData();
        fd.append('court_id', courtId);
        fd.append('date', date);
        fd.append('hour', hour);
        fd.append('token', clientToken);

        const res = await fetch('api.php?action=acquire_lock', { method: 'POST', body: fd });
        const data = await res.json();

        if (res.status === 200 && data.success) {
          currentLock = data.lock;
          showToast(`Slot jam ${currentLock.timeLabel} berhasil dikunci selama 5 menit.`, 'success');
          openCheckoutModal(currentLock);
          loadSchedule();
          loadDaysAvailability();
        } else {
          showToast(data.message, 'error');
          loadSchedule();
        }
      } catch (e) {
        showToast('Terjadi kesalahan jaringan.', 'error');
      }
    }

    function updateStepPills(activeStep) {
      for (let i = 1; i <= 5; i++) {
        const pill = document.getElementById('stepPill' + i);
        if (pill) {
          if (i === activeStep) {
            pill.classList.add('active');
          } else {
            pill.classList.remove('active');
          }
        }
      }
    }

    function initStepScrollSpy() {
      const s1 = document.getElementById('stepSectionCourt');
      const s2 = document.getElementById('stepSectionDate');
      const s3 = document.getElementById('stepSectionSlot');
      if (!s1 || !s2 || !s3) return;

      let ticking = false;
      window.addEventListener('scroll', () => {
        if (!ticking) {
          window.requestAnimationFrame(() => {
            if (document.querySelector('.modal-overlay.active')) {
              ticking = false;
              return;
            }

            const threshold = window.innerHeight * 0.42;
            const r1 = s1.getBoundingClientRect();
            const r2 = s2.getBoundingClientRect();
            const r3 = s3.getBoundingClientRect();

            if (r3.top <= threshold) {
              updateStepPills(3);
            } else if (r2.top <= threshold) {
              updateStepPills(2);
            } else if (r1.top <= threshold + 120) {
              updateStepPills(1);
            }
            ticking = false;
          });
          ticking = true;
        }
      }, { passive: true });
    }

    function openCheckoutModal(lock) {
      document.getElementById('modalCourtName').innerText = lock.courtName;
      document.getElementById('modalDateTime').innerText = `${lock.date} | Jam ${lock.timeLabel}`;
      document.getElementById('billTotal').innerText = `Rp ${lock.totalPrice.toLocaleString('id-ID')}`;
      document.getElementById('billDP').innerText = `Rp ${lock.dpAmount.toLocaleString('id-ID')}`;
      document.getElementById('billRemaining').innerText = `Rp ${lock.remainingAmount.toLocaleString('id-ID')}`;

      updateStepPills(4);
      startLockCountdown(lock.remainingSeconds);
      document.getElementById('checkoutModal').classList.add('active');
    }

    function startLockCountdown(seconds) {
      clearInterval(countdownTimer);
      let remain = seconds;
      const display = document.getElementById('lockTimerDisplay');

      function update() {
        const m = Math.floor(remain / 60);
        const s = remain % 60;
        display.innerText = `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
        if (remain <= 0) {
          clearInterval(countdownTimer);
          closeModal('checkoutModal');
          closeModal('paymentModal');
          updateStepPills(3);
          showToast('Waktu kunci 5 menit telah habis. Slot dilepas kembali.', 'warning');
          currentLock = null;
          loadSchedule();
          loadDaysAvailability();
        }
        remain--;
      }
      update();
      countdownTimer = setInterval(update, 1000);
    }

    async function cancelCurrentLock() {
      if (currentLock) {
        const fd = new FormData();
        fd.append('court_id', currentLock.courtId);
        fd.append('date', currentLock.date);
        fd.append('hour', currentLock.hour);
        fd.append('token', clientToken);
        await fetch('api.php?action=release_lock', { method: 'POST', body: fd });
        currentLock = null;
      }
      clearInterval(countdownTimer);
      closeModal('checkoutModal');
      closeModal('paymentModal');
      updateStepPills(3);
      showToast('Kunci slot dibatalkan.', 'info');
      loadSchedule();
      loadDaysAvailability();
    }

    function openPaymentModal() {
      const name = document.getElementById('custName').value.trim();
      const phone = document.getElementById('custPhone').value.trim();

      if (!name || !phone) {
        showToast('Nama Pemesan dan Nomor WhatsApp wajib diisi sebelum lanjut.', 'warning');
        document.getElementById('custName').focus();
        return;
      }

      updateStepPills(4);
      closeModal('checkoutModal');
      document.getElementById('payAmountText').innerText = `Rp ${currentLock.dpAmount.toLocaleString('id-ID')}`;
      currentPaymentMethod = 'QRIS';

      try {
        const qrisBox = document.getElementById('qrisContainer');
        qrisBox.innerHTML = '';
        const qrisPayload = `00020101021226680016ID.CO.QRIS.WWW01189360099881234567895204581253033605802ID5914FUTSALHUB6007YOGYA6304${currentLock.hour}${currentLock.dpAmount}`;
        if (typeof renderQRCode === 'function') {
          renderQRCode('qrisContainer', qrisPayload, 175);
        } else if (typeof QRCode === 'function') {
          new QRCode(qrisBox, {
            text: qrisPayload,
            width: 175,
            height: 175
          });
        }
      } catch (err) {
        console.warn('QR Code render fallback:', err);
      }

      document.getElementById('paymentModal').classList.add('active');
    }

    async function confirmPaymentOnline() {
      const name = document.getElementById('custName').value.trim();
      const phone = document.getElementById('custPhone').value.trim();
      const btn = document.getElementById('btnPayConfirm');
      btn.disabled = true;
      btn.innerText = 'Memverifikasi Pembayaran DP 50%...';

      try {
        const payload = {
          court_id: currentLock.courtId,
          date: currentLock.date,
          hour: currentLock.hour,
          customer_name: name,
          phone_number: phone,
          token: clientToken,
          payment_method: 'QRIS'
        };

        const res = await fetch('api.php?action=confirm_dp', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        });

        const data = await res.json();
        if (data.success) {
          showToast('Pembayaran DP 50% berhasil dikonfirmasi.', 'success');
          clearInterval(countdownTimer);

          lastGeneratedBookingCode = data.data.bookingCode;
          updateStepPills(5);
          closeModal('paymentModal');

          const codeEl = document.getElementById('revealedTicketCode');
          if (codeEl) codeEl.innerText = data.data.bookingCode;

          const nameEl = document.getElementById('revealedName');
          if (nameEl) nameEl.innerText = `${name} (${phone})`;

          const schedEl = document.getElementById('revealedSchedule');
          if (schedEl) schedEl.innerText = `${currentLock.courtName} | ${currentLock.date} Jam ${currentLock.timeLabel}`;

          const remEl = document.getElementById('revealedRemaining');
          if (remEl) remEl.innerText = `Rp ${currentLock.remainingAmount.toLocaleString('id-ID')}`;

          const btnTicket = document.getElementById('btnOpenDigitalTicket');
          if (btnTicket) btnTicket.href = `tiket.php?code=${data.data.bookingCode}`;

          const btnHist = document.getElementById('btnViewHistory');
          if (btnHist) btnHist.href = `riwayat.php?q=${encodeURIComponent(data.data.bookingCode)}`;

          const btnWA = document.getElementById('btnWhatsAppConfirm');
          if (btnWA && data.data.whatsappUrl) btnWA.href = data.data.whatsappUrl;

          document.getElementById('ticketSuccessModal').classList.add('active');

          currentLock = null;
          loadSchedule();
          loadDaysAvailability();
        } else {
          showToast(`Gagal: ${data.message}`, 'error');
          btn.disabled = false;
          btn.innerText = 'Konfirmasi Pembayaran DP 50%';
        }
      } catch (e) {
        showToast('Terjadi kesalahan jaringan.', 'error');
        btn.disabled = false;
        btn.innerText = 'Konfirmasi Pembayaran DP 50%';
      }
    }

    function copyTicketCode() {
      const code = document.getElementById('revealedTicketCode').innerText;
      if (code && code !== '-') {
        navigator.clipboard.writeText(code).then(() => {
          showToast(`Kode booking ${code} disalin ke clipboard.`, 'success');
        }).catch(() => {
          showToast(`Kode booking: ${code}`, 'info');
        });
      }
    }

    function finishAndReload() {
      closeModal('ticketSuccessModal');
      document.getElementById('custName').value = '';
      document.getElementById('custPhone').value = '';
      loadSchedule();
      loadDaysAvailability();
    }
  </script>
</body>
</html>
