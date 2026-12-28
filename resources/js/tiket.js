import { initThemeControls } from './theme.js';
import { apiRequest, escapeHtml, getAuthToken, renderHeaderAuth } from './api.js';

function renderNotFound(code, message) {
  const container = document.getElementById('ticketContainer');
  const desc = message
    ? escapeHtml(message)
    : code
      ? `Kode reservasi <strong class="font-mono">${escapeHtml(code)}</strong> tidak terdaftar dalam sistem.`
      : 'Masukkan kode booking Anda untuk membuka e-tiket digital.';

  container.innerHTML = `
    <div class="ticket-wrapper" style="text-align: center; padding: 3rem 1.5rem;">
      <div style="display: inline-flex; align-items: center; justify-content: center; width: 48px; height: 48px; border-radius: var(--radius-md); background: var(--danger-red-bg); color: var(--danger-red-text); border: 1px solid var(--danger-red-border); margin-bottom: 1rem;">
        <svg class="icon-svg-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
      </div>
      <h2 style="font-family: var(--font-display); color: var(--text-main); margin-bottom: 0.5rem;">Tiket Tidak Ditemukan</h2>
      <p style="color: var(--text-secondary); margin-bottom: 1.5rem; font-size: 0.9rem;">${desc}</p>
      <div style="max-width: 380px; margin: auto; display: flex; gap: 0.5rem;">
        <input type="text" id="manualTicketInput" class="text-input" placeholder="Masukkan Kode (FUT-...)" value="${escapeHtml(code || '')}">
        <button type="button" class="btn-primary-brand" id="btnSearchManual">Buka Tiket</button>
      </div>
      <div style="margin-top: 1.5rem;">
        <a href="/" class="btn-secondary-outline">Kembali ke Beranda</a>
      </div>
    </div>
  `;

  document.getElementById('btnSearchManual').addEventListener('click', () => {
    const val = document.getElementById('manualTicketInput').value.trim();
    if (val) {
      window.location.href = `/tiket?code=${encodeURIComponent(val)}`;
    }
  });
}

async function downloadTicketPDF(bookingCode) {
  const ticketEl = document.getElementById('ticketCard');
  const btn = document.getElementById('btnDownloadPdf');
  if (!ticketEl) return;

  if (typeof window.html2pdf === 'undefined') {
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
          if (clonedDoc.body) clonedDoc.body.style.background = '#ffffff';

          const clonedCard = clonedDoc.getElementById('ticketCard');
          if (clonedCard) {
            clonedCard.querySelectorAll('.no-print').forEach((el) => el.remove());
            clonedCard.style.margin = '0 auto';
            clonedCard.style.boxShadow = 'none';
            clonedCard.style.maxWidth = '620px';

            const metaGrid = clonedCard.querySelector('.ticket-meta-grid');
            if (metaGrid) metaGrid.style.gridTemplateColumns = 'repeat(2, 1fr)';
          }
        }
      },
      jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
      pagebreak: { mode: ['avoid-all'] }
    };

    await window.html2pdf().set(opt).from(ticketEl).save();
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

document.addEventListener('DOMContentLoaded', async () => {
  initThemeControls();
  const yearEl = document.getElementById('footerYear');
  if (yearEl) yearEl.textContent = String(new Date().getFullYear());

  const loggedInCustomer = renderHeaderAuth();
  const params = new URLSearchParams(window.location.search);
  const code = (params.get('code') || '').trim();

  if (!code) {
    renderNotFound('');
    return;
  }

  try {
    const { ok, data } = await apiRequest(`/tickets/${encodeURIComponent(code)}`);
    if (!ok || !data.success || !data.data) {
      renderNotFound(code, data?.message);
      return;
    }

    const ticket = data.data;
    const startH = `${String(ticket.slot_hour).padStart(2, '0')}:00`;
    const endH = `${String(Number(ticket.slot_hour) + 1).padStart(2, '0')}:00`;
    const timeLabel = `${startH} - ${endH}`;
    const total = Number(ticket.total_price).toLocaleString('id-ID');
    const paid = Number(ticket.paid_amount ?? ticket.total_price).toLocaleString('id-ID');
    const methodSuffix = ticket.payment_method ? ` (${escapeHtml(ticket.payment_method)})` : '';

    document.getElementById('ticketContainer').innerHTML = `
      <div id="ticketCard" class="ticket-wrapper">
        <div class="ticket-header">
          <h2>E-TIKET RESERVASI RESMI</h2>
          <p>FutsalHub Arena | Jl. Ring Road Selatan No. 88, Cabang Utama</p>
        </div>

        <div class="ticket-body">
          <div class="ticket-qr-container">
            <div id="qrcode" style="display: inline-block;"></div>
            <div class="font-mono" style="margin-top: 0.85rem; font-size: 1.35rem; font-weight: 700; color: #131614; letter-spacing: 0.05em;">
              ${escapeHtml(ticket.booking_code)}
            </div>
            <div style="font-size: 0.76rem; color: #454b47; margin-top: 4px;">
              Tunjukkan QR Code ini saat kedatangan di arena
            </div>
          </div>

          <div class="ticket-meta-grid">
            <div class="ticket-meta-item">
              <span class="ticket-meta-label">Nama Pemesan / Tim</span>
              <span class="ticket-meta-value">${escapeHtml(ticket.customer_name)}</span>
            </div>
            <div class="ticket-meta-item">
              <span class="ticket-meta-label">Nomor WhatsApp</span>
              <span class="ticket-meta-value font-mono">${escapeHtml(ticket.phone_number)}</span>
            </div>
            <div class="ticket-meta-item">
              <span class="ticket-meta-label">Tipe Lapangan</span>
              <span class="ticket-meta-value" style="color: var(--brand-text);">${escapeHtml(ticket.court_name)}</span>
            </div>
            <div class="ticket-meta-item">
              <span class="ticket-meta-label">Jadwal Pertandingan</span>
              <span class="ticket-meta-value">
                ${escapeHtml(ticket.booking_date)} | <strong class="font-mono" style="color: var(--brand-text);">${timeLabel} WIB</strong>
              </span>
            </div>
            <div class="ticket-meta-item">
              <span class="ticket-meta-label">Total Biaya Sewa</span>
              <span class="ticket-meta-value font-mono">Rp ${total}</span>
            </div>
            <div class="ticket-meta-item">
              <span class="ticket-meta-label">Pembayaran Online</span>
              <span class="ticket-meta-value font-mono" style="color: var(--accent-green-text);">
                Rp ${paid}${methodSuffix}
              </span>
            </div>
            <div class="ticket-meta-item" style="grid-column: 1 / -1; border-top: 1px dashed var(--border-strong); padding-top: 0.75rem;">
              <span class="ticket-meta-label">Status Pembayaran</span>
              <span class="ticket-meta-value font-mono" style="font-size: 1.15rem; color: var(--accent-green-text);">
                Lunas 100% (Terverifikasi)
              </span>
            </div>
          </div>

          <div class="no-print" style="display: flex; gap: 0.65rem; flex-wrap: wrap;">
            <button type="button" id="btnDownloadPdf" class="btn-primary-brand" style="flex: 1;">
              <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
              </svg>
              Unduh PDF
            </button>
            ${(loggedInCustomer || getAuthToken()) ? `
              <a href="/profil" class="btn-secondary-outline" style="flex: 1;">
                Riwayat di Profil
              </a>
            ` : ''}
            <a href="/" class="btn-secondary-outline" style="flex: 1;">
              Kembali ke Beranda
            </a>
          </div>
        </div>
      </div>
    `;

    if (typeof window.QRCode === 'function') {
      new window.QRCode(document.getElementById('qrcode'), {
        text: ticket.booking_code,
        width: 170,
        height: 170,
        colorDark: '#131614',
        colorLight: '#ffffff',
        correctLevel: window.QRCode.CorrectLevel.H
      });
    }

    document.getElementById('btnDownloadPdf').addEventListener('click', () => {
      downloadTicketPDF(ticket.booking_code);
    });
  } catch (err) {
    renderNotFound(code, 'Gagal terhubung ke server untuk memuat e-tiket.');
  }
});
