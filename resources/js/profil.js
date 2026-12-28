import { initThemeControls } from './theme.js';
import {
  apiRequest,
  escapeHtml,
  getAuthToken,
  renderHeaderAuth,
  saveAuthSession
} from './api.js';

function formatDateIndo(dateStr) {
  if (!dateStr) return '-';
  const d = new Date(dateStr);
  if (Number.isNaN(d.getTime())) return dateStr;
  return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
}

document.addEventListener('DOMContentLoaded', async () => {
  initThemeControls();
  const yearEl = document.getElementById('footerYear');
  if (yearEl) yearEl.textContent = String(new Date().getFullYear());

  const token = getAuthToken();
  if (!token) {
    window.location.href = `/login?redirect=${encodeURIComponent('/profil')}`;
    return;
  }

  renderHeaderAuth({ activePage: 'profil' });

  try {
    const { status, ok, data } = await apiRequest('/my-bookings');
    if (status === 401) {
      window.location.href = `/login?redirect=${encodeURIComponent('/profil')}`;
      return;
    }

    if (!ok || !data.success) {
      throw new Error(data.message || 'Gagal memuat data profil.');
    }

    const profile = data.profile;
    const bookings = data.bookings || [];

    saveAuthSession(token, {
      id: profile.id,
      name: profile.name,
      phone_number: profile.phone_number
    });
    renderHeaderAuth({ activePage: 'profil' });

    const initials = (profile.name || 'P').trim().charAt(0).toUpperCase() || 'P';
    document.getElementById('profileAvatar').textContent = initials;
    document.getElementById('profileName').textContent = profile.name;
    document.getElementById('profilePhone').textContent = profile.phone_number;
    document.getElementById('profileMemberSince').textContent = `Terdaftar sejak ${formatDateIndo(profile.created_at)}`;

    const container = document.getElementById('profileBookingsContainer');
    if (bookings.length === 0) {
      container.innerHTML = `
        <div class="profile-empty-box">
          <div style="font-weight: 700; font-size: 1rem; color: var(--text-main); margin-bottom: 0.35rem;">
            Belum Ada Riwayat Booking
          </div>
          <p style="color: var(--text-muted); font-size: 0.86rem; max-width: 420px; margin: 0 auto 1.15rem;">
            Anda belum melakukan reservasi lapangan. Silakan pilih lapangan dan jam bermain yang tersedia.
          </p>
          <a href="/#bookingFlowSection" class="btn-primary-brand">
            Lihat Jadwal &amp; Booking
          </a>
        </div>
      `;
      return;
    }

    const itemsHtml = bookings.map((b) => {
      const startH = `${String(b.slot_hour).padStart(2, '0')}:00`;
      const endH = `${String(Number(b.slot_hour) + 1).padStart(2, '0')}:00`;
      const paid = Number(b.paid_amount ?? b.total_price).toLocaleString('id-ID');
      const isCancelled = b.status === 'CANCELLED';
      const methodLabel = b.payment_method ? ` (${escapeHtml(b.payment_method)})` : '';

      return `
        <article class="profile-booking-card">
          <div class="profile-booking-main">
            <div class="profile-booking-top">
              <span class="font-mono profile-booking-code">${escapeHtml(b.booking_code)}</span>
              ${isCancelled
                ? '<span class="profile-status-badge cancelled">Dibatalkan</span>'
                : '<span class="profile-status-badge settled">Lunas 100%</span>'}
            </div>

            <div class="profile-booking-court">${escapeHtml(b.court_name)}</div>

            <div class="profile-booking-meta">
              <span>Tanggal: <strong>${escapeHtml(b.booking_date)}</strong></span>
              <span>&bull;</span>
              <span class="font-mono">Jam: <strong>${startH} - ${endH} WIB</strong></span>
              <span>&bull;</span>
              <span class="font-mono" style="color: var(--accent-green-text);">
                Rp ${paid}${methodLabel}
              </span>
            </div>
          </div>

          <div class="profile-booking-action">
            <a href="/tiket?code=${encodeURIComponent(b.booking_code)}" class="btn-primary-brand" style="padding: 0.5rem 1rem; font-size: 0.82rem;">
              Buka E-Tiket
            </a>
          </div>
        </article>
      `;
    }).join('');

    container.innerHTML = `<div id="myBookingsList" class="my-tickets-list">${itemsHtml}</div>`;
  } catch (err) {
    document.getElementById('profileBookingsContainer').innerHTML = `
      <div class="profile-empty-box">
        <div style="font-weight: 700; color: var(--danger-red-text); margin-bottom: 0.35rem;">Gagal Memuat Data</div>
        <p style="color: var(--text-muted); font-size: 0.86rem;">${escapeHtml(err.message)}</p>
      </div>
    `;
  }
});
