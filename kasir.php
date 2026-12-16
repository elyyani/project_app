<?php
/**
 * kasir.php
 * Cashier POS Dashboard - FutsalHub Arena
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/BookingEngine.php';

$engine = new BookingEngine();
$today = date('Y-m-d');
$courts = $engine->getCourts();
$searchQuery = trim((string)($_GET['search'] ?? ''));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars(VENUE_NAME) ?> - Dasbor Kasir &amp; POS Lapangan</title>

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
          <span class="brand-tagline">POS Kasir &amp; Lapangan</span>
        </div>
      </a>

      <nav class="nav-menu" aria-label="Navigasi kasir">
        <a href="index.php" class="nav-link-item">Jadwal &amp; Booking</a>
        <a href="kasir.php" class="nav-link-item active">Dasbor Kasir POS</a>
        <a href="tiket.php" class="nav-link-item">E-Tiket</a>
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
      <a href="index.php" class="nav-link-item">Jadwal &amp; Booking</a>
      <a href="kasir.php" class="nav-link-item active">Dasbor Kasir POS</a>
      <a href="tiket.php" class="nav-link-item">E-Tiket</a>
    </div>
  </header>

  <main class="container">

    <section class="page-header">
      <div class="page-title">
        <span class="section-tag">Operasional Meja Depan</span>
        <h1>Dasbor Kasir &amp; Operasional Lapangan</h1>
        <p>Validasi kode e-tiket pelanggan, catat pelunasan sisa 50%, dan kelola pemesanan walk-in di tempat.</p>
      </div>
      <div style="display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap;">
        <div class="control-group">
          <label for="kasirDateFilter" class="control-label">Tanggal Operasional</label>
          <input type="date" id="kasirDateFilter" class="date-input" value="<?= $today ?>" onchange="loadCashierData()">
        </div>
      </div>
    </section>

    <!-- Mode Switcher: Reservasi Online vs Walk-In -->
    <div class="cashier-mode-tabs" role="tablist" aria-label="Pilih Mode Reservasi Kasir">
      <button type="button" id="tabModeOnline" class="cashier-mode-tab active" role="tab" aria-selected="true" onclick="switchKasirMode('ONLINE')">
        <span>Reservasi Online</span>
        <span id="badgeCountOnline" class="cashier-tab-count">0</span>
      </button>
      <button type="button" id="tabModeWalkin" class="cashier-mode-tab" role="tab" aria-selected="false" onclick="switchKasirMode('WALKIN')">
        <span>Reservasi Walk-In</span>
        <span id="badgeCountWalkin" class="cashier-tab-count">0</span>
      </button>
    </div>

    <section class="cashier-stats">
      <div class="stat-card">
        <div id="statLabelTotal" class="stat-label">Total Booking Online</div>
        <div id="statTotalBookings" class="stat-val">0</div>
      </div>
      <div class="stat-card">
        <div id="statLabelDP" class="stat-label">Penerimaan DP Online (50%)</div>
        <div id="statDPOnline" class="stat-val" style="color: var(--info-blue-text);">Rp 0</div>
      </div>
      <div class="stat-card">
        <div id="statLabelSettle" class="stat-label">Pelunasan Kasir (Tunai/QRIS)</div>
        <div id="statCashierPaid" class="stat-val" style="color: var(--accent-green-text);">Rp 0</div>
      </div>
      <div class="stat-card">
        <div id="statLabelOmzet" class="stat-label">Total Kas / Omzet Online</div>
        <div id="statTotalOmzet" class="stat-val" style="color: var(--brand-text);">Rp 0</div>
      </div>
    </section>

    <div class="cashier-grid">

      <div id="kasirLeftColumn" style="display: flex; flex-direction: column; gap: 1.5rem;">

        <div id="ticketLookupCard" class="cashier-card" style="order: 1;">
          <div class="cashier-card-title">
            <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 14l2 2 4-4"/>
            </svg>
            <span id="lookupCardTitle">Validasi E-Tiket &amp; Pelunasan Online</span>
          </div>

          <div style="display: flex; gap: 0.5rem; margin-bottom: 1rem;">
            <input type="text" id="searchBookingCode" class="text-input" placeholder="Masukkan Kode Booking Online (FUT-...)" value="<?= htmlspecialchars($searchQuery) ?>" onkeydown="if(event.key==='Enter'){event.preventDefault();searchTicket();}" style="flex: 1;">
            <button type="button" class="btn-primary-brand" onclick="searchTicket()">
              Cari
            </button>
          </div>

          <div id="settlementDetailBox" class="settlement-detail-box" style="display: none;">
            <div style="font-size: 0.85rem; margin-bottom: 0.45rem;">
              <strong>Kode Booking:</strong> <span id="detailBookingCode" class="font-mono" style="color: var(--brand-text); font-weight: 700;">-</span>
            </div>
            <div style="font-size: 0.85rem; margin-bottom: 0.25rem;">
              <strong>Penyewa:</strong> <span id="detailCustomer">-</span>
            </div>
            <div style="font-size: 0.85rem; margin-bottom: 0.75rem;">
              <strong>Jadwal:</strong> <span id="detailCourt">-</span>
            </div>

            <div class="bill-card" style="margin-bottom: 0.75rem; background: var(--bg-surface);">
              <div class="bill-row">
                <span>Total Sewa Lapangan</span>
                <span id="detailTotalPrice" class="font-mono">Rp 0</span>
              </div>
              <div id="detailBillRowDP" class="bill-row" style="color: var(--accent-green-text);">
                <span id="detailPaidLabel">DP 50% (Dibayar Online)</span>
                <span id="detailPaidDP" class="font-mono">Rp 0</span>
              </div>
              <div class="bill-row remaining" style="font-size: 0.95rem; border-top: 1px dashed var(--border-strong); padding-top: 0.5rem; margin-top: 0.3rem;">
                <span id="detailRemainingLabel">Wajib Dilunasi di Kasir</span>
                <span id="detailRemaining" class="font-mono">Rp 0</span>
              </div>
            </div>

            <div id="settlementActionButtons" style="display: flex; gap: 0.5rem; flex-wrap: wrap;"></div>
          </div>
        </div>

        <div id="walkinFormCard" class="cashier-card" style="display: none; order: 0;">
          <div class="cashier-card-title">
            <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/>
            </svg>
            <span>Reservasi Pelanggan Walk-In</span>
          </div>

          <div style="display: flex; flex-direction: column; gap: 0.85rem;">
            <div class="control-group">
              <label class="control-label" for="walkinCourt">Pilih Lapangan</label>
              <select id="walkinCourt" class="select-input" onchange="loadWalkinSchedule()">
                <?php foreach ($courts as $c): ?>
                  <option value="<?= $c['id'] ?>" data-offpeak="<?= (float)$c['off_peak_rate'] ?>" data-peak="<?= (float)$c['peak_rate'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="control-group">
              <label class="control-label" for="walkinHour">Pilih Jam Tersedia</label>
              <select id="walkinHour" class="select-input" onchange="updateWalkinSlotSummary()">
                <?php for ($h = OPERATING_HOUR_START; $h < OPERATING_HOUR_END; $h++): ?>
                  <option value="<?= $h ?>"><?= sprintf('%02d:00 - %02d:00', $h, $h + 1) ?></option>
                <?php endfor; ?>
              </select>
              <div id="walkinSlotSummary" style="margin-top: 0.35rem; font-size: 0.76rem; color: var(--text-muted);">
                Memuat ketersediaan slot real-time...
              </div>
            </div>

            <div class="control-group">
              <label class="control-label" for="walkinCustName">Nama Pelanggan / Tim</label>
              <input type="text" id="walkinCustName" class="text-input" placeholder="Nama pemesan langsung di lokasi">
            </div>

            <div class="control-group">
              <label class="control-label" for="walkinCustPhone">Nomor WhatsApp (Opsional)</label>
              <input type="tel" id="walkinCustPhone" class="text-input" placeholder="08xxxxxxxxxx">
            </div>

            <button type="button" id="btnOpenWalkinModal" class="btn-primary-brand" onclick="openWalkInPaymentModal()" style="margin-top: 0.35rem; width: 100%;">
              Pesan Sekarang
            </button>

            <div id="walkinLastResult" style="display: none; background: var(--accent-green-bg); border: 1px solid var(--accent-green-border); border-radius: var(--radius-md); padding: 0.85rem; font-size: 0.82rem; color: var(--accent-green-text);">
              <div style="font-weight: 700; margin-bottom: 0.35rem;">
                Booking Walk-In Berhasil: <span id="walkinLastCode" class="font-mono">-</span>
              </div>
              <a id="walkinLastTicketLink" href="#" target="_blank" class="btn-secondary-outline btn-table-sm" style="display: inline-flex;">
                Buka / Cetak E-Tiket
              </a>
            </div>
          </div>
        </div>

      </div>

      <div class="cashier-card">
        <div class="cashier-card-title">
          <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
          </svg>
          <span id="tableCardTitle">Jadwal &amp; Status Pembayaran Online Hari Ini</span>
        </div>

        <div style="overflow-x: auto;">
          <table class="data-table">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Lapangan</th>
                <th>Jam</th>
                <th>Penyewa</th>
                <th>Finansial</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="bookingsTableBody">
              <tr>
                <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                  Memuat data transaksi dari server...
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>

  </main>

  <footer class="site-footer">
    <div class="footer-bottom">
      <div>&copy; <?= date('Y') ?> <?= htmlspecialchars(VENUE_NAME) ?>.</div>
      <div>Dasbor Kasir POS</div>
    </div>
  </footer>

  <!-- MODAL PEMBAYARAN WALK-IN (CASH / QRIS OTOMATIS) -->
  <div id="walkinPaymentModal" class="modal-overlay">
    <div class="modal-box">
      <div class="modal-header">
        <h3>
          <svg class="icon-svg-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>
          </svg>
          Pembayaran Walk-In (Lunas 100%)
        </h3>
        <button type="button" class="modal-close-btn" onclick="closeWalkInPaymentModal()" title="Tutup" aria-label="Tutup">
          <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
          </svg>
        </button>
      </div>
      <div class="modal-body">
        <div style="font-size: 0.85rem; margin-bottom: 1rem; background: var(--bg-subtle); padding: 0.85rem 1rem; border-radius: var(--radius-md); border: 1px solid var(--border); display: flex; flex-direction: column; gap: 0.3rem;">
          <div><strong>Pelanggan:</strong> <span id="walkinModalCust">-</span></div>
          <div><strong>Lapangan:</strong> <span id="walkinModalCourt" style="color: var(--brand-text); font-weight: 700;">-</span></div>
          <div><strong>Jadwal:</strong> <span id="walkinModalSchedule" class="font-mono" style="font-weight: 700;">-</span></div>
        </div>

        <div style="background: var(--brand-soft); border: 1px solid var(--brand-border); border-radius: var(--radius-md); padding: 0.95rem; text-align: center; margin-bottom: 1.1rem;">
          <div style="font-size: 0.75rem; color: var(--brand-text); font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em;">Total Tagihan Lunas (Tanpa DP)</div>
          <div id="walkinModalAmount" class="font-mono" style="font-size: 1.7rem; font-weight: 700; color: var(--brand-text); margin-top: 0.2rem;">Rp 0</div>
        </div>

        <div style="margin-bottom: 0.5rem;">
          <span class="control-label" style="display: block; margin-bottom: 0.5rem;">Pilih Metode Pembayaran</span>
          <div class="walkin-method-grid">
            <button type="button" id="btnWalkinMethodCash" class="walkin-method-btn active" onclick="selectWalkInPayMethod('CASH')">
              <svg class="icon-svg-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="3"/>
              </svg>
              <span>Cash (Tunai)</span>
            </button>
            <button type="button" id="btnWalkinMethodQris" class="walkin-method-btn" onclick="selectWalkInPayMethod('QRIS_KASIR')">
              <svg class="icon-svg-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3zM17 17h4v4h-4zM14 20h2"/>
              </svg>
              <span>QR (QRIS)</span>
            </button>
          </div>
        </div>

        <!-- Info Cash -->
        <div id="walkinCashBox" style="background: var(--bg-subtle); border: 1px solid var(--border); border-radius: var(--radius-md); padding: 1rem; text-align: center; margin-bottom: 1rem; font-size: 0.85rem; color: var(--text-secondary);">
          Terima pembayaran tunai sebesar <strong id="walkinCashAmountText" style="color: var(--text-main);">Rp 0</strong> langsung di meja kasir.
        </div>

        <!-- QR Code QRIS Muncul Otomatis -->
        <div id="walkinQrisBox" style="display: none; text-align: center; background: #ffffff; padding: 1.25rem 1rem; border-radius: var(--radius-md); border: 1px solid var(--border); margin-bottom: 1rem;">
          <div style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; margin-bottom: 0.8rem; background: #fef2f2; border: 1px solid #fecaca; padding: 0.25rem 0.7rem; border-radius: var(--radius-sm);">
            <span style="background: #dc2626; color: #ffffff; font-weight: 800; font-size: 0.72rem; letter-spacing: 0.05em; padding: 0.12rem 0.4rem; border-radius: 3px;">QRIS</span>
            <span style="font-size: 0.78rem; font-weight: 700; color: #991b1b;">Scan untuk Bayar Walk-In</span>
          </div>

          <div style="display: flex; justify-content: center; margin: 0.35rem 0;">
            <div id="walkinQrisContainer" style="display: inline-flex; align-items: center; justify-content: center; padding: 0.7rem; background: #ffffff; border: 1px solid #e2e8f0; border-radius: var(--radius-md);"></div>
          </div>

          <div style="font-size: 0.76rem; color: #475569; margin-top: 0.65rem; line-height: 1.45;">
            Tunjukkan QR ini ke pelanggan untuk dipindai via mobile banking atau e-wallet.
          </div>
        </div>

        <button type="button" id="btnConfirmWalkinPay" class="btn-primary-brand" onclick="submitWalkInBooking()" style="width: 100%; padding: 0.82rem;">
          Konfirmasi Lunas Tunai
        </button>
      </div>
    </div>
  </div>

  <div id="toastContainer" class="toast-container"></div>

  <script src="js/qrcode.min.js"></script>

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

    let activeKasirMode = 'ONLINE';
    let selectedWalkinPayMethod = 'CASH';
    let pendingWalkinDraft = null;
    let walkinScheduleSlots = [];

    document.addEventListener('DOMContentLoaded', () => {
      const currentTheme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
      syncThemeIcons(currentTheme);

      const initialSearch = document.getElementById('searchBookingCode').value.trim();
      if (initialSearch.toUpperCase().startsWith('FUT-WLK-')) {
        switchKasirMode('WALKIN', true);
      } else {
        switchKasirMode('ONLINE', true);
      }

      if (initialSearch) {
        searchTicket();
      }
      setInterval(loadCashierData, 5000);

      const walkinModal = document.getElementById('walkinPaymentModal');
      if (walkinModal) {
        walkinModal.addEventListener('click', (e) => {
          if (e.target === walkinModal) closeWalkInPaymentModal();
        });
      }
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeWalkInPaymentModal();
      });
    });

    function switchKasirMode(mode, preserveSearch = false) {
      activeKasirMode = (mode === 'WALKIN') ? 'WALKIN' : 'ONLINE';

      const tabOnline = document.getElementById('tabModeOnline');
      const tabWalkin = document.getElementById('tabModeWalkin');
      const lookupCard = document.getElementById('ticketLookupCard');
      const walkinCard = document.getElementById('walkinFormCard');
      const lookupTitle = document.getElementById('lookupCardTitle');
      const searchInput = document.getElementById('searchBookingCode');
      const tableTitle = document.getElementById('tableCardTitle');
      const detailBox = document.getElementById('settlementDetailBox');

      if (activeKasirMode === 'ONLINE') {
        tabOnline.classList.add('active');
        tabOnline.setAttribute('aria-selected', 'true');
        tabWalkin.classList.remove('active');
        tabWalkin.setAttribute('aria-selected', 'false');

        lookupCard.style.display = 'block';
        walkinCard.style.display = 'none';
        lookupTitle.textContent = 'Validasi E-Tiket & Pelunasan Online';
        searchInput.placeholder = 'Masukkan Kode Booking Online (FUT-...)';
        tableTitle.textContent = 'Jadwal & Status Pembayaran Online Hari Ini';

        document.getElementById('statLabelTotal').textContent = 'Total Booking Online';
        document.getElementById('statLabelDP').textContent = 'Penerimaan DP Online (50%)';
        document.getElementById('statLabelSettle').textContent = 'Pelunasan Kasir (Tunai/QRIS)';
        document.getElementById('statLabelOmzet').textContent = 'Total Kas / Omzet Online';
      } else {
        tabWalkin.classList.add('active');
        tabWalkin.setAttribute('aria-selected', 'true');
        tabOnline.classList.remove('active');
        tabOnline.setAttribute('aria-selected', 'false');

        lookupCard.style.display = 'none';
        walkinCard.style.display = 'block';
        tableTitle.textContent = 'Jadwal & Status Pembayaran Walk-In Hari Ini';

        document.getElementById('statLabelTotal').textContent = 'Total Booking Walk-In';
        document.getElementById('statLabelDP').textContent = 'Pelunasan Tunai (Cash)';
        document.getElementById('statLabelSettle').textContent = 'Pelunasan QRIS Kasir';
        document.getElementById('statLabelOmzet').textContent = 'Total Kas / Omzet Walk-In';
      }

      if (!preserveSearch) {
        searchInput.value = '';
        detailBox.style.display = 'none';
      }

      loadCashierData();
    }

    function showToast(message, type = 'info') {
      const container = document.getElementById('toastContainer');
      const toast = document.createElement('div');
      toast.className = `toast toast-${type}`;
      toast.textContent = message;
      container.appendChild(toast);
      setTimeout(() => toast.remove(), 4000);
    }

    async function loadCashierData() {
      const date = document.getElementById('kasirDateFilter').value;
      try {
        const res = await fetch(`api.php?action=get_cashier_data&date=${encodeURIComponent(date)}&source=${encodeURIComponent(activeKasirMode)}`);
        const result = await res.json();
        if (result.success) {
          const d = result.data;
          document.getElementById('statTotalBookings').innerText = d.totalBookings;
          if (activeKasirMode === 'WALKIN') {
            document.getElementById('statDPOnline').innerText = `Rp ${(d.walkinCash || 0).toLocaleString('id-ID')}`;
            document.getElementById('statCashierPaid').innerText = `Rp ${(d.walkinQris || 0).toLocaleString('id-ID')}`;
          } else {
            document.getElementById('statDPOnline').innerText = `Rp ${d.dpOnline.toLocaleString('id-ID')}`;
            document.getElementById('statCashierPaid').innerText = `Rp ${d.cashierPaid.toLocaleString('id-ID')}`;
          }
          document.getElementById('statTotalOmzet').innerText = `Rp ${d.totalOmzet.toLocaleString('id-ID')}`;

          const badgeOnline = document.getElementById('badgeCountOnline');
          const badgeWalkin = document.getElementById('badgeCountWalkin');
          if (badgeOnline && typeof d.onlineCount !== 'undefined') badgeOnline.innerText = d.onlineCount;
          if (badgeWalkin && typeof d.walkinCount !== 'undefined') badgeWalkin.innerText = d.walkinCount;

          renderBookingsTable(d.bookings);
        }
      } catch (e) {
        console.error("Gagal memuat data kasir:", e);
      }

      if (activeKasirMode === 'WALKIN') {
        loadWalkinSchedule();
      }
    }

    async function loadWalkinSchedule() {
      const courtSel = document.getElementById('walkinCourt');
      const dateInput = document.getElementById('kasirDateFilter');
      const hourSel = document.getElementById('walkinHour');
      const summaryEl = document.getElementById('walkinSlotSummary');
      const openBtn = document.getElementById('btnOpenWalkinModal');
      if (!courtSel || !dateInput || !hourSel) return;

      const courtId = courtSel.value;
      const date = dateInput.value;
      const previousHour = hourSel.value;

      try {
        const res = await fetch(`api.php?action=get_schedule&court_id=${encodeURIComponent(courtId)}&date=${encodeURIComponent(date)}`);
        const result = await res.json();
        if (!result.success || !result.data || !Array.isArray(result.data.slots)) {
          return;
        }

        walkinScheduleSlots = result.data.slots;
        hourSel.innerHTML = '';

        let availableCount = 0;
        let firstAvailableHour = null;
        let previousIsAvailable = false;

        walkinScheduleSlots.forEach((slot) => {
          const opt = document.createElement('option');
          opt.value = String(slot.hour);

          if (slot.status === 'AVAILABLE') {
            availableCount++;
            if (firstAvailableHour === null) firstAvailableHour = String(slot.hour);
            if (String(slot.hour) === previousHour) previousIsAvailable = true;

            const tierLabel = slot.isPeak ? 'Peak' : 'Reguler';
            opt.textContent = `${slot.timeLabel} — Tersedia (${tierLabel}: Rp ${Number(slot.price).toLocaleString('id-ID')})`;
          } else if (slot.status === 'LOCKED') {
            const remSec = slot.lock && typeof slot.lock.remainingSeconds !== 'undefined' ? slot.lock.remainingSeconds : 0;
            opt.disabled = true;
            opt.textContent = `${slot.timeLabel} — Dikunci Pemesan Online (${remSec} dtk)`;
          } else {
            opt.disabled = true;
            opt.textContent = `${slot.timeLabel} — Sudah Terisi`;
          }

          hourSel.appendChild(opt);
        });

        if (previousIsAvailable) {
          hourSel.value = previousHour;
        } else if (firstAvailableHour !== null) {
          hourSel.value = firstAvailableHour;
        }

        if (openBtn) {
          openBtn.disabled = (availableCount === 0);
        }

        updateWalkinSlotSummary();
      } catch (e) {
        if (summaryEl) {
          summaryEl.textContent = 'Gagal sinkronisasi jadwal slot.';
          summaryEl.style.color = 'var(--danger-red-text)';
        }
      }
    }

    function updateWalkinSlotSummary() {
      const hourSel = document.getElementById('walkinHour');
      const summaryEl = document.getElementById('walkinSlotSummary');
      if (!hourSel || !summaryEl || !walkinScheduleSlots.length) return;

      const availableCount = walkinScheduleSlots.filter((s) => s.status === 'AVAILABLE').length;
      const selectedHour = parseInt(hourSel.value, 10);
      const selectedSlot = walkinScheduleSlots.find((s) => s.hour === selectedHour);

      if (availableCount === 0) {
        summaryEl.style.color = 'var(--danger-red-text)';
        summaryEl.textContent = 'Semua 16 slot pada tanggal & lapangan ini sudah penuh / terkunci.';
        return;
      }

      summaryEl.style.color = 'var(--text-muted)';
      if (selectedSlot && selectedSlot.status === 'AVAILABLE') {
        summaryEl.textContent = `Tersedia ${availableCount} dari ${walkinScheduleSlots.length} slot • Tarif jam ini: Rp ${Number(selectedSlot.price).toLocaleString('id-ID')} (tersambung ke web user)`;
      } else {
        summaryEl.textContent = `Tersedia ${availableCount} dari ${walkinScheduleSlots.length} slot (tersambung ke web user)`;
      }
    }

    function renderBookingsTable(bookings) {
      const tbody = document.getElementById('bookingsTableBody');
      tbody.innerHTML = '';

      if (!bookings || bookings.length === 0) {
        const emptyLabel = (activeKasirMode === 'WALKIN')
          ? 'Belum ada pesanan Walk-In tercatat untuk tanggal ini.'
          : 'Belum ada pesanan Online tercatat untuk tanggal ini.';
        tbody.innerHTML = `
          <tr>
            <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 2rem;">
              ${emptyLabel}
            </td>
          </tr>
        `;
        return;
      }

      bookings.forEach(b => {
        const tr = document.createElement('tr');
        const startH = String(b.slot_hour).padStart(2, '0') + ':00';
        const endH = String(parseInt(b.slot_hour) + 1).padStart(2, '0') + ':00';
        const rem = parseFloat(b.remaining_amount);
        const total = parseFloat(b.total_price);

        let badgeHtml = '';
        let actionHtml = '';

        if (b.status === 'SETTLED') {
          badgeHtml = '<span class="badge-fully-paid">Lunas (100%)</span>';
          actionHtml = `<a href="tiket.php?code=${b.booking_code}" class="btn-secondary-outline btn-table-sm">Lihat Tiket</a>`;
        } else if (b.status === 'DP_PAID') {
          badgeHtml = '<span class="badge-partially-paid">DP (50%)</span>';
          actionHtml = `
            <div style="display: flex; gap: 0.35rem; align-items: center;">
              <button type="button" class="btn-primary-brand btn-table-sm" onclick="quickSettle('${b.booking_code}')">
                Pelunasan
              </button>
              <a href="tiket.php?code=${b.booking_code}" class="btn-secondary-outline btn-table-sm">Tiket</a>
            </div>
          `;
        } else {
          badgeHtml = '<span style="color: var(--text-muted); font-size: 0.75rem;">Dibatalkan</span>';
          actionHtml = '-';
        }

        tr.innerHTML = `
          <td><strong class="font-mono" style="color: var(--brand-text);">${b.booking_code}</strong></td>
          <td>${b.court_name}</td>
          <td class="font-mono" style="white-space: nowrap;">${startH} - ${endH}</td>
          <td>
            <strong>${b.customer_name}</strong><br>
            <small style="color: var(--text-muted);">${b.phone_number}</small>
          </td>
          <td class="font-mono" style="font-size: 0.78rem;">
            Total: Rp ${total.toLocaleString('id-ID')}<br>
            <small style="color: ${rem > 0 ? 'var(--warning-amber-text)' : 'var(--accent-green-text)'}; font-weight: 700;">
              ${rem > 0 ? 'Sisa: Rp ' + rem.toLocaleString('id-ID') : 'Lunas'}
            </small>
          </td>
          <td>${badgeHtml}</td>
          <td>${actionHtml}</td>
        `;
        tbody.appendChild(tr);
      });
    }

    async function searchTicket() {
      const code = document.getElementById('searchBookingCode').value.trim();
      const box = document.getElementById('settlementDetailBox');

      if (!code) {
        showToast('Ketik kode booking terlebih dahulu.', 'warning');
        return;
      }

      try {
        const res = await fetch(`api.php?action=search_ticket&code=${encodeURIComponent(code)}&source=${encodeURIComponent(activeKasirMode)}`);
        const data = await res.json();

        if (res.status === 200 && data.success) {
          const b = data.data;
          const total = parseFloat(b.total_price);
          const dp = parseFloat(b.dp_amount);
          const rem = parseFloat(b.remaining_amount);

          document.getElementById('detailBookingCode').innerText = b.booking_code;
          document.getElementById('detailCustomer').innerText = `${b.customer_name} (${b.phone_number})`;
          document.getElementById('detailCourt').innerText = `${b.court_name} | ${b.booking_date} (Jam ${String(b.slot_hour).padStart(2, '0')}:00)`;
          document.getElementById('detailTotalPrice').innerText = `Rp ${total.toLocaleString('id-ID')}`;

          const dpRow = document.getElementById('detailBillRowDP');
          const remLabel = document.getElementById('detailRemainingLabel');
          const remEl = document.getElementById('detailRemaining');

          if (b.source === 'WALKIN') {
            dpRow.style.display = 'none';
            remLabel.innerText = 'Status Pelunasan (Tanpa DP)';
            remEl.style.color = 'var(--accent-green-text)';
            remEl.innerText = `Lunas 100% (${b.payment_method || 'CASH'})`;
          } else {
            dpRow.style.display = 'flex';
            document.getElementById('detailPaidLabel').innerText = 'DP 50% (Dibayar Online)';
            document.getElementById('detailPaidDP').innerText = `Rp ${dp.toLocaleString('id-ID')}`;
            remLabel.innerText = 'Wajib Dilunasi di Kasir';
            remEl.style.color = '';
            remEl.innerText = `Rp ${rem.toLocaleString('id-ID')}`;
          }

          const btnContainer = document.getElementById('settlementActionButtons');
          if (b.status === 'SETTLED') {
            btnContainer.innerHTML = (b.source === 'WALKIN')
              ? `<span style="color: var(--accent-green-text); font-weight: 700; font-size: 0.85rem;">Walk-In langsung lunas 100% di kasir (tanpa DP).</span>`
              : `<span style="color: var(--accent-green-text); font-weight: 700; font-size: 0.85rem;">Booking ini sudah lunas 100%.</span>`;
          } else if (b.status === 'DP_PAID') {
            btnContainer.innerHTML = `
              <button type="button" class="btn-primary-brand" onclick="executeSettlement('${b.booking_code}', 'CASH')" style="flex: 1;">
                Lunasi Tunai (Cash)
              </button>
              <button type="button" class="btn-secondary-outline" onclick="executeSettlement('${b.booking_code}', 'QRIS_KASIR')" style="flex: 1;">
                Lunasi QRIS Kasir
              </button>
            `;
          } else {
            btnContainer.innerHTML = `<span style="color: var(--danger-red-text); font-size: 0.85rem;">Booking ini berstatus dibatalkan.</span>`;
          }

          box.style.display = 'block';
        } else {
          box.style.display = 'none';
          showToast(data.message, 'error');
        }
      } catch (e) {
        showToast('Gagal mencari tiket.', 'error');
      }
    }

    async function quickSettle(code) {
      document.getElementById('searchBookingCode').value = code;
      await searchTicket();
      window.scrollTo({ top: 150, behavior: 'smooth' });
    }

    async function executeSettlement(code, method) {
      try {
        const fd = new FormData();
        fd.append('booking_code', code);
        fd.append('payment_method', method);

        const res = await fetch('api.php?action=settle_cashier', { method: 'POST', body: fd });
        const data = await res.json();

        if (data.success) {
          showToast(`Pelunasan ${code} berhasil. Status: LUNAS 100%`, 'success');
          searchTicket();
          loadCashierData();
        } else {
          showToast(`Gagal: ${data.message}`, 'error');
        }
      } catch (e) {
        showToast('Terjadi kesalahan jaringan.', 'error');
      }
    }

    function openWalkInPaymentModal() {
      const courtSel = document.getElementById('walkinCourt');
      const opt = courtSel.options[courtSel.selectedIndex];
      const courtId = courtSel.value;
      const courtName = opt ? opt.text : '-';
      const offPeak = parseFloat(opt ? opt.getAttribute('data-offpeak') : 0);
      const peak = parseFloat(opt ? opt.getAttribute('data-peak') : 0);

      const hourVal = document.getElementById('walkinHour').value;
      const hour = parseInt(hourVal, 10);
      const name = document.getElementById('walkinCustName').value.trim();
      const phone = document.getElementById('walkinCustPhone').value.trim();
      const date = document.getElementById('kasirDateFilter').value;

      if (!hourVal || Number.isNaN(hour)) {
        showToast('Tidak ada slot jam yang tersedia pada tanggal ini.', 'warning');
        return;
      }

      if (walkinScheduleSlots.length > 0) {
        const matchedSlot = walkinScheduleSlots.find((s) => s.hour === hour);
        if (!matchedSlot || matchedSlot.status !== 'AVAILABLE') {
          showToast('Slot jam tersebut baru saja terisi atau sedang dikunci pemesan online.', 'error');
          loadWalkinSchedule();
          return;
        }
      }

      if (!name) {
        showToast('Nama pelanggan walk-in wajib diisi.', 'warning');
        document.getElementById('walkinCustName').focus();
        return;
      }

      const matchedSlot = walkinScheduleSlots.find((s) => s.hour === hour);
      const peakStartHour = <?= (int)PEAK_HOUR_START ?>;
      const totalAmount = matchedSlot ? Number(matchedSlot.price) : ((hour >= peakStartHour) ? peak : offPeak);
      const startH = String(hour).padStart(2, '0') + ':00';
      const endH = String(hour + 1).padStart(2, '0') + ':00';

      pendingWalkinDraft = {
        court_id: courtId,
        date: date,
        hour: hour,
        customer_name: name,
        phone_number: phone,
        total_amount: totalAmount
      };

      document.getElementById('walkinModalCust').innerText = phone ? `${name} (${phone})` : name;
      document.getElementById('walkinModalCourt').innerText = courtName;
      document.getElementById('walkinModalSchedule').innerText = `${date} | ${startH} - ${endH} WIB`;
      document.getElementById('walkinModalAmount').innerText = `Rp ${totalAmount.toLocaleString('id-ID')}`;
      document.getElementById('walkinCashAmountText').innerText = `Rp ${totalAmount.toLocaleString('id-ID')}`;

      selectWalkInPayMethod('CASH');
      document.getElementById('walkinPaymentModal').classList.add('active');
    }

    function closeWalkInPaymentModal() {
      const modal = document.getElementById('walkinPaymentModal');
      if (modal) modal.classList.remove('active');
    }

    function selectWalkInPayMethod(method) {
      selectedWalkinPayMethod = (method === 'QRIS_KASIR') ? 'QRIS_KASIR' : 'CASH';

      const btnCash = document.getElementById('btnWalkinMethodCash');
      const btnQris = document.getElementById('btnWalkinMethodQris');
      const cashBox = document.getElementById('walkinCashBox');
      const qrisBox = document.getElementById('walkinQrisBox');
      const btnConfirm = document.getElementById('btnConfirmWalkinPay');

      if (selectedWalkinPayMethod === 'QRIS_KASIR') {
        btnQris.classList.add('active');
        btnCash.classList.remove('active');
        cashBox.style.display = 'none';
        qrisBox.style.display = 'block';
        btnConfirm.innerText = 'Konfirmasi Pembayaran QRIS';

        const qrisContainer = document.getElementById('walkinQrisContainer');
        qrisContainer.innerHTML = '';
        const amt = pendingWalkinDraft ? pendingWalkinDraft.total_amount : 0;
        const hr = pendingWalkinDraft ? pendingWalkinDraft.hour : 8;
        const qrisPayload = `00020101021226680016ID.CO.QRIS.WWW01189360099881234567895204581253033605802ID5914FUTSALHUB6007YOGYA6304WLK${hr}${amt}`;
        if (typeof QRCode === 'function') {
          new QRCode(qrisContainer, {
            text: qrisPayload,
            width: 175,
            height: 175,
            colorDark: "#131614",
            colorLight: "#ffffff"
          });
        }
      } else {
        btnCash.classList.add('active');
        btnQris.classList.remove('active');
        qrisBox.style.display = 'none';
        cashBox.style.display = 'block';
        btnConfirm.innerText = 'Konfirmasi Lunas Tunai';
      }
    }

    async function submitWalkInBooking() {
      if (!pendingWalkinDraft) return;

      const btnConfirm = document.getElementById('btnConfirmWalkinPay');
      const originalText = btnConfirm.innerText;
      btnConfirm.disabled = true;
      btnConfirm.innerText = 'Memproses...';

      try {
        const payload = {
          court_id: pendingWalkinDraft.court_id,
          date: pendingWalkinDraft.date,
          hour: pendingWalkinDraft.hour,
          customer_name: pendingWalkinDraft.customer_name,
          phone_number: pendingWalkinDraft.phone_number,
          payment_method: selectedWalkinPayMethod
        };

        const res = await fetch('api.php?action=walkin_booking', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        });

        const data = await res.json();
        if (data.success) {
          closeWalkInPaymentModal();
          pendingWalkinDraft = null;
          showToast(`Walk-In lunas (${selectedWalkinPayMethod === 'QRIS_KASIR' ? 'QRIS' : 'Cash'}). Kode: ${data.data.bookingCode}`, 'success');
          document.getElementById('walkinCustName').value = '';
          document.getElementById('walkinCustPhone').value = '';

          const lastBox = document.getElementById('walkinLastResult');
          const lastCode = document.getElementById('walkinLastCode');
          const lastLink = document.getElementById('walkinLastTicketLink');
          if (lastBox && lastCode && lastLink) {
            lastCode.textContent = data.data.bookingCode;
            lastLink.href = `tiket.php?code=${encodeURIComponent(data.data.bookingCode)}`;
            lastBox.style.display = 'block';
          }

          loadCashierData();
        } else {
          showToast(`Gagal: ${data.message}`, 'error');
          loadCashierData();
        }
      } catch (e) {
        showToast('Gagal mencatat booking walk-in.', 'error');
      } finally {
        btnConfirm.disabled = false;
        btnConfirm.innerText = originalText;
      }
    }
  </script>
</body>
</html>
