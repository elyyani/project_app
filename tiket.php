<?php
/**
 * tiket.php
 * Digital E-Ticket - FutsalHub Arena
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/BookingEngine.php';

$engine = new BookingEngine();
$code = trim((string)($_GET['code'] ?? ''));
$ticket = $code ? $engine->getTicketByCode($code) : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Tiket Digital - <?= htmlspecialchars(VENUE_NAME) ?></title>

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
          <span class="brand-tagline">E-Tiket Digital</span>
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
      </div>
    </div>

    <div id="mobileDrawer" class="mobile-drawer">
      <a href="index.php#top" class="nav-link-item">Beranda</a>
      <a href="index.php#keunggulan" class="nav-link-item">Fasilitas</a>
      <a href="index.php#lapangan" class="nav-link-item">Lapangan</a>
      <a href="index.php#bookingFlowSection" class="nav-link-item">Jadwal &amp; Booking</a>
    </div>
  </header>

  <main class="container">

    <div id="ticketContainer">
      <?php if (!$ticket): ?>
        <div class="ticket-wrapper" style="text-align: center; padding: 3rem 1.5rem;">
          <div style="display: inline-flex; align-items: center; justify-content: center; width: 48px; height: 48px; border-radius: var(--radius-md); background: var(--danger-red-bg); color: var(--danger-red-text); border: 1px solid var(--danger-red-border); margin-bottom: 1rem;">
            <svg class="icon-svg-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
          </div>
          <h2 style="font-family: var(--font-display); color: var(--text-main); margin-bottom: 0.5rem;">Tiket Tidak Ditemukan</h2>
          <p style="color: var(--text-secondary); margin-bottom: 1.5rem; font-size: 0.9rem;">
            <?= $code ? "Kode reservasi <strong class=\"font-mono\">" . htmlspecialchars($code) . "</strong> tidak terdaftar dalam sistem." : "Masukkan kode booking Anda untuk membuka e-tiket digital." ?>
          </p>
          <div style="max-width: 380px; margin: auto; display: flex; gap: 0.5rem;">
            <input type="text" id="manualTicketInput" class="text-input" placeholder="Masukkan Kode (FUT-...)">
            <button type="button" class="btn-primary-brand" onclick="searchManualTicket()">Buka Tiket</button>
          </div>
          <div style="margin-top: 1.5rem;">
            <a href="index.php" class="btn-secondary-outline">Kembali ke Beranda</a>
          </div>
        </div>
      <?php else:
        $isSettled = ($ticket['status'] === 'SETTLED');
        $startH = sprintf('%02d:00', $ticket['slot_hour']);
        $endH   = sprintf('%02d:00', $ticket['slot_hour'] + 1);
        $timeLabel = "{$startH} - {$endH}";
        $total  = (float)$ticket['total_price'];
        $dp     = (float)$ticket['dp_amount'];
        $rem    = (float)$ticket['remaining_amount'];
      ?>
        <div id="ticketCard" class="ticket-wrapper">

          <div class="ticket-header">
            <h2>E-TIKET RESERVASI RESMI</h2>
            <p><?= htmlspecialchars(VENUE_NAME) ?> | <?= htmlspecialchars(VENUE_LOCATION) ?></p>
          </div>

          <div class="ticket-body">

            <div class="ticket-qr-container">
              <div id="qrcode" style="display: inline-block;"></div>
              <div class="font-mono" style="margin-top: 0.85rem; font-size: 1.35rem; font-weight: 700; color: #131614; letter-spacing: 0.05em;">
                <?= htmlspecialchars($ticket['booking_code']) ?>
              </div>
              <div style="font-size: 0.76rem; color: #454b47; margin-top: 4px;">
                Tunjukkan QR Code ini kepada petugas kasir saat kedatangan di arena
              </div>
            </div>

            <div class="ticket-meta-grid">
              <div class="ticket-meta-item">
                <span class="ticket-meta-label">Nama Pemesan / Tim</span>
                <span class="ticket-meta-value"><?= htmlspecialchars($ticket['customer_name']) ?></span>
              </div>
              <div class="ticket-meta-item">
                <span class="ticket-meta-label">Nomor WhatsApp</span>
                <span class="ticket-meta-value font-mono"><?= htmlspecialchars($ticket['phone_number']) ?></span>
              </div>
              <div class="ticket-meta-item">
                <span class="ticket-meta-label">Tipe Lapangan</span>
                <span class="ticket-meta-value" style="color: var(--brand-text);"><?= htmlspecialchars($ticket['court_name']) ?></span>
              </div>
              <div class="ticket-meta-item">
                <span class="ticket-meta-label">Jadwal Pertandingan</span>
                <span class="ticket-meta-value">
                  <?= htmlspecialchars($ticket['booking_date']) ?> | <strong class="font-mono" style="color: var(--brand-text);"><?= $timeLabel ?> WIB</strong>
                </span>
              </div>
              <div class="ticket-meta-item">
                <span class="ticket-meta-label">Total Biaya Sewa</span>
                <span class="ticket-meta-value font-mono">Rp <?= number_format($total, 0, ',', '.') ?></span>
              </div>
              <?php if (($ticket['source'] ?? 'ONLINE') === 'WALKIN'): ?>
                <div class="ticket-meta-item">
                  <span class="ticket-meta-label">Pembayaran Walk-In</span>
                  <span class="ticket-meta-value font-mono" style="color: var(--accent-green-text);">
                    Rp <?= number_format($total, 0, ',', '.') ?><?= !empty($ticket['payment_method']) ? ' (' . htmlspecialchars((string)$ticket['payment_method']) . ')' : '' ?>
                  </span>
                </div>
                <div class="ticket-meta-item" style="grid-column: 1 / -1; border-top: 1px dashed var(--border-strong); padding-top: 0.75rem;">
                  <span class="ticket-meta-label">Status Pembayaran</span>
                  <span class="ticket-meta-value font-mono" style="font-size: 1.15rem; color: var(--accent-green-text);">
                    Lunas 100% di Kasir (Tanpa DP)
                  </span>
                </div>
              <?php else: ?>
                <div class="ticket-meta-item">
                  <span class="ticket-meta-label">Uang Muka (DP 50%)</span>
                  <span class="ticket-meta-value font-mono" style="color: var(--accent-green-text);">
                    Rp <?= number_format($dp, 0, ',', '.') ?><?= !empty($ticket['payment_method']) ? ' (' . htmlspecialchars((string)$ticket['payment_method']) . ')' : '' ?>
                  </span>
                </div>
                <div class="ticket-meta-item" style="grid-column: 1 / -1; border-top: 1px dashed var(--border-strong); padding-top: 0.75rem;">
                  <span class="ticket-meta-label">Sisa Pelunasan di Kasir</span>
                  <span class="ticket-meta-value font-mono" style="font-size: 1.15rem; color: <?= $isSettled ? 'var(--accent-green-text)' : 'var(--warning-amber-text)' ?>;">
                    <?= $isSettled ? 'Rp 0 (Sudah Lunas)' : 'Rp ' . number_format($rem, 0, ',', '.') ?>
                  </span>
                </div>
              <?php endif; ?>
            </div>

            <div class="no-print" style="display: flex; gap: 0.65rem; flex-wrap: wrap;">
              <button type="button" id="btnDownloadPdf" class="btn-primary-brand" style="flex: 1;" onclick="downloadTicketPDF('<?= htmlspecialchars($ticket['booking_code'], ENT_QUOTES) ?>')">
                <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                Unduh PDF
              </button>
              <a href="index.php" class="btn-secondary-outline" style="flex: 1;">
                Kembali ke Beranda
              </a>
            </div>

          </div>
        </div>
      <?php endif; ?>
    </div>

  </main>

  <footer class="site-footer no-print">
    <div class="footer-bottom">
      <div>&copy; <?= date('Y') ?> <?= htmlspecialchars(VENUE_NAME) ?>.</div>
      <div>Sistem Reservasi Lapangan Futsal</div>
    </div>
  </footer>

  <script src="js/qrcode.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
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

      <?php if ($ticket): ?>
        new QRCode(document.getElementById("qrcode"), {
          text: "<?= addslashes($ticket['booking_code']) ?>",
          width: 170,
          height: 170,
          colorDark: "#131614",
          colorLight: "#ffffff",
          correctLevel: QRCode.CorrectLevel.H
        });
      <?php endif; ?>
    });

    function searchManualTicket() {
      const code = document.getElementById('manualTicketInput').value.trim();
      if (code) {
        window.location.href = `tiket.php?code=${encodeURIComponent(code)}`;
      }
    }

    async function downloadTicketPDF(bookingCode) {
      const ticketEl = document.getElementById('ticketCard');
      const btn = document.getElementById('btnDownloadPdf');
      if (!ticketEl) return;

      if (typeof html2pdf === 'undefined') {
        window.print();
        return;
      }

      const originalHtml = btn ? btn.innerHTML : '';
      if (btn) {
        btn.disabled = true;
        btn.textContent = 'Menyiapkan PDF...';
      }

      const prevScrollX = window.scrollX || window.pageXOffset || 0;
      const prevScrollY = window.scrollY || window.pageYOffset || 0;
      const prevScrollBehavior = document.documentElement.style.scrollBehavior;

      try {
        document.documentElement.style.scrollBehavior = 'auto';
        window.scrollTo(0, 0);

        const opt = {
          margin: [10, 10, 10, 10],
          filename: `E-Tiket-${bookingCode || 'FutsalHub'}.pdf`,
          image: { type: 'jpeg', quality: 0.98 },
          html2canvas: {
            scale: 2,
            useCORS: true,
            backgroundColor: '#ffffff',
            scrollX: 0,
            scrollY: 0,
            ignoreElements: (el) => el.classList && el.classList.contains('no-print'),
            onclone: (clonedDoc) => {
              clonedDoc.documentElement.classList.remove('dark');
              clonedDoc.documentElement.setAttribute('data-theme', 'light');
              clonedDoc.documentElement.style.colorScheme = 'light';
              if (clonedDoc.body) {
                clonedDoc.body.style.background = '#ffffff';
              }

              const overlay = clonedDoc.querySelector('.html2pdf__overlay');
              if (overlay) {
                overlay.style.bottom = 'auto';
                overlay.style.height = 'auto';
                overlay.style.overflow = 'visible';
              }

              const container = clonedDoc.querySelector('.html2pdf__container');
              if (container) {
                container.style.margin = '0 auto';
              }

              const clonedCard = clonedDoc.getElementById('ticketCard');
              if (clonedCard) {
                clonedCard.querySelectorAll('.no-print').forEach((el) => el.remove());
                clonedCard.style.margin = '0 auto';
                clonedCard.style.boxShadow = 'none';
                clonedCard.style.maxWidth = '620px';

                const metaGrid = clonedCard.querySelector('.ticket-meta-grid');
                if (metaGrid) {
                  metaGrid.style.gridTemplateColumns = 'repeat(2, 1fr)';
                }
              }
            }
          },
          jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
          pagebreak: { mode: ['avoid-all'] }
        };

        await html2pdf().set(opt).from(ticketEl).save();
      } catch (err) {
        console.error('Gagal mengunduh PDF:', err);
        window.print();
      } finally {
        window.scrollTo(prevScrollX, prevScrollY);
        document.documentElement.style.scrollBehavior = prevScrollBehavior;
        if (btn) {
          btn.disabled = false;
          btn.innerHTML = originalHtml;
        }
      }
    }
  </script>
</body>
</html>
