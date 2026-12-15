<?php
/**
 * riwayat.php
 * Cek Status Booking Pelanggan - FutsalHub Arena
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/BookingEngine.php';

$engine = new BookingEngine();
$search = trim((string)($_GET['q'] ?? ''));
$history = $engine->getBookingHistory($search);

$countAll = count($history);
$countConfirmed = 0;
$countSettled = 0;
$countCourt1 = 0;
$countCourt2 = 0;
$todayDate = date('Y-m-d');
$countToday = 0;
$countUpcoming = 0;

$daysMap = ['Sun' => 'Minggu', 'Mon' => 'Senin', 'Tue' => 'Selasa', 'Wed' => 'Rabu', 'Thu' => 'Kamis', 'Fri' => 'Jumat', 'Sat' => 'Sabtu'];
$monthsMap = ['01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr', '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu', '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des'];

foreach ($history as $h) {
    if ($h['status'] === 'SETTLED') $countSettled++;
    if ($h['status'] === 'CONFIRMED' || $h['status'] === 'DP_PAID') $countConfirmed++;
    if ((int)$h['court_id'] === 1) $countCourt1++;
    if ((int)$h['court_id'] === 2) $countCourt2++;
    if ($h['booking_date'] === $todayDate) $countToday++;
    if ($h['booking_date'] >= $todayDate) $countUpcoming++;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cek Status Booking - <?= htmlspecialchars(VENUE_NAME) ?></title>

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
          <span class="brand-tagline">Pelacakan Jadwal</span>
        </div>
      </a>

      <nav class="nav-menu" aria-label="Navigasi utama">
        <a href="index.php#top" class="nav-link-item">Beranda</a>
        <a href="index.php#keunggulan" class="nav-link-item">Fasilitas</a>
        <a href="index.php#lapangan" class="nav-link-item">Lapangan</a>
        <a href="index.php#bookingFlowSection" class="nav-link-item">Jadwal &amp; Booking</a>
        <a href="riwayat.php" class="nav-link-item active">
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
      <a href="index.php#top" class="nav-link-item">Beranda</a>
      <a href="index.php#keunggulan" class="nav-link-item">Fasilitas</a>
      <a href="index.php#lapangan" class="nav-link-item">Lapangan</a>
      <a href="index.php#bookingFlowSection" class="nav-link-item">Jadwal &amp; Booking</a>
      <a href="riwayat.php" class="nav-link-item active">Cek Booking</a>
    </div>
  </header>

  <main class="container" style="margin-top: 2rem; margin-bottom: 3.5rem;">

    <div style="margin-bottom: 1.75rem;">
      <span class="section-tag">Pelacakan Jadwal</span>
      <h1 class="section-heading-display">Cek Status Booking Lapangan</h1>
      <p class="section-desc-subtle">
        Masukkan Kode Booking (contoh: FUT-...) atau nomor WhatsApp Anda untuk melihat rincian jadwal, status DP 50%, dan membuka e-tiket digital.
      </p>
    </div>

    <div class="filter-bar-card">
      <form method="GET" action="riwayat.php" onsubmit="event.preventDefault(); applyFilters();" style="display: flex; gap: 0.75rem; width: 100%; flex-wrap: wrap; align-items: center;">
        <div style="position: relative; flex: 1; min-width: 240px;">
          <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="position: absolute; left: 0.9rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none;">
            <circle cx="11" cy="11" r="7"/><path d="M21 21l-4.35-4.35"/>
          </svg>
          <input
            type="text"
            id="filterSearchInput"
            name="q"
            class="text-input"
            placeholder="Cari Kode Booking (FUT-...), Nama Pemesan, atau Nomor WhatsApp..."
            value="<?= htmlspecialchars($search) ?>"
            oninput="handleSearchInput(this.value)"
            style="width: 100%; height: 44px; padding-left: 2.6rem;"
          >
        </div>
        <button type="submit" class="btn-primary-brand" style="height: 44px; padding: 0 1.4rem;">
          Cari Jadwal
        </button>
        <?php if ($search !== ''): ?>
          <a href="riwayat.php" class="btn-secondary-outline" style="height: 44px;">
            Tampilkan Semua
          </a>
        <?php endif; ?>
      </form>

      <div class="filter-dropdowns-row">
        <div class="filter-select-group">
          <label for="filterStatusSelect" class="filter-select-label">Status Reservasi</label>
          <select id="filterStatusSelect" class="filter-dropdown-select" onchange="handleDropdownFilterChange()">
            <option value="ALL">Semua Status (<?= $countAll ?>)</option>
            <option value="DP_PAID">DP 50% Aktif (<?= $countConfirmed ?>)</option>
            <option value="SETTLED">Lunas (<?= $countSettled ?>)</option>
          </select>
        </div>

        <div class="filter-select-group">
          <label for="filterCourtSelect" class="filter-select-label">Jenis Lapangan</label>
          <select id="filterCourtSelect" class="filter-dropdown-select" onchange="handleDropdownFilterChange()">
            <option value="ALL">Semua Lapangan (<?= $countAll ?>)</option>
            <option value="1">Lapangan 1 - Vinyl (<?= $countCourt1 ?>)</option>
            <option value="2">Lapangan 2 - Rumput Sintetis (<?= $countCourt2 ?>)</option>
          </select>
        </div>

        <div class="filter-select-group">
          <label for="filterDateSelect" class="filter-select-label">Waktu / Jadwal</label>
          <select id="filterDateSelect" class="filter-dropdown-select" onchange="handleDropdownFilterChange()">
            <option value="ALL">Semua Jadwal Tanggal</option>
            <option value="TODAY">Hari Ini (<?= $countToday ?>)</option>
            <option value="UPCOMING">Jadwal Mendatang (<?= $countUpcoming ?>)</option>
          </select>
        </div>
      </div>

      <div class="filter-meta-bar">
        <div>
          Menampilkan <strong id="visibleCountBadge" class="font-mono" style="color: var(--brand-text); font-size: 1rem;"><?= $countAll ?></strong> dari <strong><?= $countAll ?></strong> reservasi
        </div>
        <div>
          <button type="button" id="btnResetFilter" class="btn-secondary-outline" onclick="resetAllFilters()" style="display: none; padding: 0.35rem 0.85rem; font-size: 0.8rem;">
            Reset Filter
          </button>
        </div>
      </div>
    </div>

    <section>
      <?php if (empty($history)): ?>
        <div style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 3rem 1.5rem; text-align: center;">
          <h3 style="font-family: var(--font-display); font-size: 1.25rem; color: var(--text-main); margin-bottom: 0.5rem;">Data Booking Tidak Ditemukan</h3>
          <p style="color: var(--text-muted); max-width: 480px; margin: 0 auto 1.5rem auto; font-size: 0.9rem; line-height: 1.6;">
            <?= $search !== ''
              ? "Tidak ada jadwal booking yang cocok dengan kata kunci '<strong>" . htmlspecialchars($search) . "</strong>'. Pastikan nomor WhatsApp atau kode booking yang Anda masukkan sudah benar."
              : "Belum ada pesanan yang tercatat dalam sistem. Silakan lakukan reservasi lapangan terlebih dahulu." ?>
          </p>
          <a href="index.php#bookingFlowSection" class="btn-primary-brand">
            Lihat Jadwal &amp; Booking Sekarang
          </a>
        </div>
      <?php else: ?>
        <div id="bookingCardsContainer" style="display: flex; flex-direction: column; gap: 1rem;">
          <?php foreach ($history as $item):
            $startH = sprintf('%02d:00', $item['slot_hour']);
            $endH   = sprintf('%02d:00', $item['slot_hour'] + 1);
            $timeLabel = "{$startH} - {$endH}";
            $isSettled = ($item['status'] === 'SETTLED');
            $waUrl = buildWhatsAppBookingUrl(
                $item['booking_code'],
                $item['customer_name'],
                $item['court_name'],
                $item['booking_date'],
                $timeLabel,
                (float)$item['dp_amount']
            );
            $ts = strtotime($item['booking_date']);
            $dayName = $daysMap[date('D', $ts)] ?? date('D', $ts);
            $dNum = date('d', $ts);
            $mStr = $monthsMap[date('m', $ts)] ?? date('M', $ts);
            $yNum = date('Y', $ts);
            $formattedDate = "{$dayName}, {$dNum} {$mStr} {$yNum}";
            $searchBlob = strtolower($item['booking_code'] . ' ' . $item['customer_name'] . ' ' . $item['phone_number'] . ' ' . $item['court_name'] . ' ' . $item['booking_date'] . ' ' . $timeLabel . ' ' . $formattedDate);
          ?>
            <div class="history-card"
                 data-status="<?= $item['status'] ?>"
                 data-court-id="<?= $item['court_id'] ?>"
                 data-date="<?= $item['booking_date'] ?>"
                 data-search="<?= htmlspecialchars($searchBlob) ?>">

              <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1rem; border-bottom: 1px dashed var(--border); padding-bottom: 0.85rem;">
                <div>
                  <div style="display: flex; align-items: center; gap: 0.55rem; margin-bottom: 0.2rem;">
                    <span class="font-mono" style="font-size: 1.15rem; font-weight: 700; color: var(--brand-text); letter-spacing: 0.03em;"><?= htmlspecialchars($item['booking_code']) ?></span>
                    <button type="button" class="btn-secondary-outline" onclick="copyBookingCode('<?= htmlspecialchars($item['booking_code']) ?>')" style="padding: 2px 8px; font-size: 0.72rem;">
                      Salin
                    </button>
                  </div>
                  <div style="font-size: 0.78rem; color: var(--text-muted);">Dibuat: <?= htmlspecialchars($item['created_at']) ?></div>
                </div>
                <div>
                  <?php if ($isSettled): ?>
                    <span class="status-badge-settled">Lunas (100%)</span>
                  <?php else: ?>
                    <span class="status-badge-dp">DP 50% Aktif</span>
                  <?php endif; ?>
                </div>
              </div>

              <div class="schedule-highlight-box">
                <div class="time-slot-badge" title="Jam Main">
                  <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                  </svg>
                  <span class="time-digit"><?= $timeLabel ?></span>
                  <span class="time-tz">WIB</span>
                </div>
                <div class="date-highlight-badge" title="Tanggal Main">
                  <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                  </svg>
                  <span><?= htmlspecialchars($formattedDate) ?></span>
                </div>
                <div class="court-type-pill <?= (int)$item['court_id'] === 1 ? 'vinyl' : 'grass' ?>" title="Jenis Lapangan">
                  <span><?= htmlspecialchars($item['court_name']) ?></span>
                </div>
              </div>

              <div class="ticket-meta-grid" style="margin-bottom: 1.15rem;">
                <div class="ticket-meta-item">
                  <span class="ticket-meta-label">Nama Pemesan</span>
                  <span class="ticket-meta-value"><?= htmlspecialchars($item['customer_name']) ?></span>
                </div>
                <div class="ticket-meta-item">
                  <span class="ticket-meta-label">Nomor WhatsApp</span>
                  <span class="ticket-meta-value font-mono" style="font-size: 0.88rem;"><?= htmlspecialchars($item['phone_number']) ?></span>
                </div>
                <?php if (($item['source'] ?? 'ONLINE') === 'WALKIN'): ?>
                  <div class="ticket-meta-item">
                    <span class="ticket-meta-label">Pelunasan Walk-In (100%)</span>
                    <span class="ticket-meta-value font-mono" style="color: var(--accent-green-text);">
                      Rp <?= number_format((float)$item['total_price'], 0, ',', '.') ?><?= !empty($item['payment_method']) ? ' (' . htmlspecialchars((string)$item['payment_method']) . ')' : '' ?>
                    </span>
                  </div>
                  <div class="ticket-meta-item">
                    <span class="ticket-meta-label">Status Pembayaran</span>
                    <span class="ticket-meta-value font-mono" style="color: var(--accent-green-text); font-size: 1rem;">
                      Lunas (Tanpa DP)
                    </span>
                  </div>
                <?php else: ?>
                  <div class="ticket-meta-item">
                    <span class="ticket-meta-label">Uang Muka DP 50%</span>
                    <span class="ticket-meta-value font-mono" style="color: var(--accent-green-text);">
                      Rp <?= number_format((float)$item['dp_amount'], 0, ',', '.') ?><?= !empty($item['payment_method']) ? ' (' . htmlspecialchars((string)$item['payment_method']) . ')' : '' ?>
                    </span>
                  </div>
                  <div class="ticket-meta-item">
                    <span class="ticket-meta-label">Sisa Pelunasan di Kasir</span>
                    <span class="ticket-meta-value font-mono" style="color: <?= $isSettled ? 'var(--accent-green-text)' : 'var(--warning-amber-text)' ?>; font-size: 1rem;">
                      <?= $isSettled ? 'Rp 0 (Sudah Lunas)' : 'Rp ' . number_format((float)$item['remaining_amount'], 0, ',', '.') ?>
                    </span>
                  </div>
                <?php endif; ?>
              </div>

              <div style="display: flex; gap: 0.65rem; flex-wrap: wrap;">
                <a href="<?= htmlspecialchars($waUrl) ?>" target="_blank" class="btn-wa-action">
                  <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/>
                  </svg>
                  Konfirmasi WA Admin
                </a>
                <a href="tiket.php?code=<?= urlencode($item['booking_code']) ?>" class="btn-primary-brand">
                  Buka E-Tiket Resmi
                </a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div id="noFilterResults" style="display: none; background: var(--bg-card); border: 1px dashed var(--border); border-radius: var(--radius-lg); padding: 2.75rem 1.5rem; text-align: center; margin-top: 1rem;">
          <h3 style="font-family: var(--font-display); font-size: 1.2rem; color: var(--text-main); margin-bottom: 0.45rem;">Tidak Ada Jadwal yang Cocok</h3>
          <p style="color: var(--text-muted); max-width: 420px; margin: 0 auto 1.25rem auto; font-size: 0.875rem; line-height: 1.5;">
            Tidak ditemukan data reservasi yang sesuai dengan kombinasi filter yang Anda pilih.
          </p>
          <button type="button" class="btn-secondary-outline" onclick="resetAllFilters()">
            Reset Semua Filter
          </button>
        </div>
      <?php endif; ?>
    </section>

  </main>

  <div id="toastContainer" class="toast-container"></div>

  <footer class="site-footer">
    <div class="footer-bottom">
      <div>&copy; <?= date('Y') ?> <?= htmlspecialchars(VENUE_NAME) ?>.</div>
      <div>Sistem Reservasi Lapangan Futsal</div>
    </div>
  </footer>

  <script>
    let activeFilters = {
      status: 'ALL',
      court: 'ALL',
      date: 'ALL',
      search: ''
    };

    function showToast(message, type = 'info') {
      const container = document.getElementById('toastContainer');
      const toast = document.createElement('div');
      toast.className = `toast toast-${type}`;
      toast.textContent = message;
      container.appendChild(toast);
      setTimeout(() => toast.remove(), 3500);
    }

    function copyBookingCode(code) {
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(code).then(() => {
          showToast(`Kode booking ${code} berhasil disalin.`, 'success');
        }).catch(() => {
          showToast(`Kode booking: ${code}`, 'info');
        });
      } else {
        showToast(`Kode booking: ${code}`, 'info');
      }
    }

    function handleDropdownFilterChange() {
      const statusSelect = document.getElementById('filterStatusSelect');
      const courtSelect = document.getElementById('filterCourtSelect');
      const dateSelect = document.getElementById('filterDateSelect');

      if (statusSelect) activeFilters.status = statusSelect.value;
      if (courtSelect) activeFilters.court = courtSelect.value;
      if (dateSelect) activeFilters.date = dateSelect.value;

      applyFilters();
    }

    function handleSearchInput(val) {
      activeFilters.search = val.trim().toLowerCase();
      applyFilters();
    }

    function resetAllFilters() {
      activeFilters = { status: 'ALL', court: 'ALL', date: 'ALL', search: '' };

      const statusSelect = document.getElementById('filterStatusSelect');
      const courtSelect = document.getElementById('filterCourtSelect');
      const dateSelect = document.getElementById('filterDateSelect');
      const searchInput = document.getElementById('filterSearchInput');

      if (statusSelect) statusSelect.value = 'ALL';
      if (courtSelect) courtSelect.value = 'ALL';
      if (dateSelect) dateSelect.value = 'ALL';
      if (searchInput) searchInput.value = '';

      applyFilters();
    }

    function applyFilters() {
      const cards = document.querySelectorAll('.history-card');
      const todayStr = '<?= date("Y-m-d") ?>';
      let visibleCount = 0;

      cards.forEach(card => {
        const cardStatus = card.getAttribute('data-status');
        const cardCourtId = card.getAttribute('data-court-id');
        const cardDate = card.getAttribute('data-date');
        const cardSearchText = card.getAttribute('data-search') || '';

        let matchStatus = (activeFilters.status === 'ALL') ||
                          (cardStatus === activeFilters.status) ||
                          (activeFilters.status === 'DP_PAID' && (cardStatus === 'DP_PAID' || cardStatus === 'CONFIRMED'));

        let matchCourt = (activeFilters.court === 'ALL') || (cardCourtId === activeFilters.court);

        let matchDate = true;
        if (activeFilters.date === 'TODAY') {
          matchDate = (cardDate === todayStr);
        } else if (activeFilters.date === 'UPCOMING') {
          matchDate = (cardDate >= todayStr);
        }

        let matchSearch = true;
        if (activeFilters.search) {
          matchSearch = cardSearchText.includes(activeFilters.search);
        }

        if (matchStatus && matchCourt && matchDate && matchSearch) {
          card.style.display = 'block';
          visibleCount++;
        } else {
          card.style.display = 'none';
        }
      });

      const countBadge = document.getElementById('visibleCountBadge');
      if (countBadge) countBadge.innerText = visibleCount;

      const noResultsBox = document.getElementById('noFilterResults');
      if (noResultsBox) {
        if (visibleCount === 0 && cards.length > 0) {
          noResultsBox.style.display = 'block';
        } else {
          noResultsBox.style.display = 'none';
        }
      }

      const isFiltered = (activeFilters.status !== 'ALL' || activeFilters.court !== 'ALL' || activeFilters.date !== 'ALL' || activeFilters.search !== '');
      const resetBtn = document.getElementById('btnResetFilter');
      if (resetBtn) resetBtn.style.display = isFiltered ? 'inline-flex' : 'none';
    }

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
