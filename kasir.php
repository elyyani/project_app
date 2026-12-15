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
        <a href="riwayat.php" class="nav-link-item">Riwayat Booking</a>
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
      <a href="riwayat.php" class="nav-link-item">Riwayat Booking</a>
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

    <section class="cashier-stats">
      <div class="stat-card">
        <div class="stat-label">Total Booking Hari Ini</div>
        <div id="statTotalBookings" class="stat-val">0</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Penerimaan DP Online (50%)</div>
        <div id="statDPOnline" class="stat-val" style="color: var(--info-blue-text);">Rp 0</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Pelunasan Kasir (Tunai/QRIS)</div>
        <div id="statCashierPaid" class="stat-val" style="color: var(--accent-green-text);">Rp 0</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Total Kas / Omzet Masuk</div>
        <div id="statTotalOmzet" class="stat-val" style="color: var(--brand-text);">Rp 0</div>
      </div>
    </section>

    <div class="cashier-grid">

      <div style="display: flex; flex-direction: column; gap: 1.5rem;">

        <div class="cashier-card">
          <div class="cashier-card-title">
            <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 14l2 2 4-4"/>
            </svg>
            <span>Validasi E-Tiket &amp; Pelunasan 50%</span>
          </div>

          <div style="display: flex; gap: 0.5rem; margin-bottom: 1rem;">
            <input type="text" id="searchBookingCode" class="text-input" placeholder="Masukkan Kode Booking (FUT-...)" value="<?= htmlspecialchars($searchQuery) ?>" style="flex: 1;">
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
              <div class="bill-row" style="color: var(--accent-green-text);">
                <span>DP 50% (Dibayar Online)</span>
                <span id="detailPaidDP" class="font-mono">Rp 0</span>
              </div>
              <div class="bill-row remaining" style="font-size: 0.95rem; border-top: 1px dashed var(--border-strong); padding-top: 0.5rem; margin-top: 0.3rem;">
                <span>Wajib Dilunasi di Kasir</span>
                <span id="detailRemaining" class="font-mono">Rp 0</span>
              </div>
            </div>

            <div id="settlementActionButtons" style="display: flex; gap: 0.5rem; flex-wrap: wrap;"></div>
          </div>
        </div>

        <div class="cashier-card">
          <div class="cashier-card-title">
            <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/>
            </svg>
            <span>Reservasi Pelanggan Walk-In</span>
          </div>

          <div style="display: flex; flex-direction: column; gap: 0.85rem;">
            <div class="control-group">
              <label class="control-label" for="walkinCourt">Pilih Lapangan</label>
              <select id="walkinCourt" class="select-input">
                <?php foreach ($courts as $c): ?>
                  <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="control-group">
              <label class="control-label" for="walkinHour">Pilih Jam</label>
              <select id="walkinHour" class="select-input">
                <?php for ($h = OPERATING_HOUR_START; $h < OPERATING_HOUR_END; $h++): ?>
                  <option value="<?= $h ?>"><?= sprintf('%02d:00 - %02d:00', $h, $h + 1) ?></option>
                <?php endfor; ?>
              </select>
            </div>

            <div class="control-group">
              <label class="control-label" for="walkinCustName">Nama Pelanggan / Tim</label>
              <input type="text" id="walkinCustName" class="text-input" placeholder="Nama pemesan langsung di lokasi">
            </div>

            <div class="control-group">
              <label class="control-label" for="walkinCustPhone">Nomor WhatsApp (Opsional)</label>
              <input type="tel" id="walkinCustPhone" class="text-input" placeholder="08xxxxxxxxxx">
            </div>

            <div class="control-group">
              <label class="control-label" for="walkinPaymentOption">Opsi Pembayaran Walk-In</label>
              <select id="walkinPaymentOption" class="select-input">
                <option value="LUNAS">Langsung Lunas 100% (Check-In)</option>
                <option value="DP50">Bayar DP 50% Dulu</option>
              </select>
            </div>

            <button type="button" class="btn-primary-brand" onclick="submitWalkInBooking()" style="margin-top: 0.25rem; width: 100%;">
              Catat Booking Walk-In
            </button>
          </div>
        </div>

      </div>

      <div class="cashier-card">
        <div class="cashier-card-title">
          <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
          </svg>
          <span>Jadwal &amp; Status Pembayaran Hari Ini</span>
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

  <div id="toastContainer" class="toast-container"></div>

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

      loadCashierData();
      const initialSearch = document.getElementById('searchBookingCode').value.trim();
      if (initialSearch) {
        searchTicket();
      }
      setInterval(loadCashierData, 5000);
    });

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
        const res = await fetch(`api.php?action=get_cashier_data&date=${date}`);
        const result = await res.json();
        if (result.success) {
          const d = result.data;
          document.getElementById('statTotalBookings').innerText = d.totalBookings;
          document.getElementById('statDPOnline').innerText = `Rp ${d.dpOnline.toLocaleString('id-ID')}`;
          document.getElementById('statCashierPaid').innerText = `Rp ${d.cashierPaid.toLocaleString('id-ID')}`;
          document.getElementById('statTotalOmzet').innerText = `Rp ${d.totalOmzet.toLocaleString('id-ID')}`;

          renderBookingsTable(d.bookings);
        }
      } catch (e) {
        console.error("Gagal memuat data kasir:", e);
      }
    }

    function renderBookingsTable(bookings) {
      const tbody = document.getElementById('bookingsTableBody');
      tbody.innerHTML = '';

      if (!bookings || bookings.length === 0) {
        tbody.innerHTML = `
          <tr>
            <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 2rem;">
              Belum ada pesanan lapangan tercatat untuk tanggal ini.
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
        const res = await fetch(`api.php?action=search_ticket&code=${encodeURIComponent(code)}`);
        const data = await res.json();

        if (res.status === 200 && data.success) {
          const b = data.data;
          document.getElementById('detailBookingCode').innerText = b.booking_code;
          document.getElementById('detailCustomer').innerText = `${b.customer_name} (${b.phone_number})`;
          document.getElementById('detailCourt').innerText = `${b.court_name} | ${b.booking_date} (Jam ${String(b.slot_hour).padStart(2, '0')}:00)`;
          document.getElementById('detailTotalPrice').innerText = `Rp ${parseFloat(b.total_price).toLocaleString('id-ID')}`;
          document.getElementById('detailPaidDP').innerText = `Rp ${parseFloat(b.dp_amount).toLocaleString('id-ID')}`;
          document.getElementById('detailRemaining').innerText = `Rp ${parseFloat(b.remaining_amount).toLocaleString('id-ID')}`;

          const btnContainer = document.getElementById('settlementActionButtons');
          if (b.status === 'SETTLED') {
            btnContainer.innerHTML = `<span style="color: var(--accent-green-text); font-weight: 700; font-size: 0.85rem;">Booking ini sudah lunas 100%.</span>`;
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

    async function submitWalkInBooking() {
      const courtId = document.getElementById('walkinCourt').value;
      const hour = document.getElementById('walkinHour').value;
      const name = document.getElementById('walkinCustName').value.trim();
      const phone = document.getElementById('walkinCustPhone').value.trim();
      const date = document.getElementById('kasirDateFilter').value;
      const payOption = document.getElementById('walkinPaymentOption').value;

      if (!name) {
        showToast('Nama pelanggan walk-in wajib diisi.', 'warning');
        return;
      }

      try {
        const payload = {
          court_id: courtId,
          date: date,
          hour: hour,
          customer_name: name,
          phone_number: phone,
          payment_option: payOption
        };

        const res = await fetch('api.php?action=walkin_booking', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        });

        const data = await res.json();
        if (data.success) {
          showToast(`Booking walk-in dicatat. Kode: ${data.data.bookingCode}`, 'success');
          document.getElementById('walkinCustName').value = '';
          document.getElementById('walkinCustPhone').value = '';
          loadCashierData();
        } else {
          showToast(`Gagal: ${data.message}`, 'error');
        }
      } catch (e) {
        showToast('Gagal mencatat booking walk-in.', 'error');
      }
    }
  </script>
</body>
</html>
