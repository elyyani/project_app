import { initThemeControls } from './theme.js';
import {
  apiRequest,
  escapeHtml,
  getAuthToken,
  getStoredCustomer,
  renderHeaderAuth
} from './api.js';

let clientToken = localStorage.getItem('futsal_client_token');
if (!clientToken) {
  clientToken = 'usr_' + Math.random().toString(36).substring(2, 10);
  localStorage.setItem('futsal_client_token', clientToken);
}

let currentLock = null;
let countdownTimer = null;
let loggedInCustomer = null;
let isManualNavClick = false;
const navSections = ['top', 'keunggulan', 'lapangan', 'bookingFlowSection'];

function buildDaysAhead() {
  const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
  const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
  const list = [];

  for (let i = 0; i < 7; i++) {
    const dt = new Date();
    dt.setDate(dt.getDate() + i);
    const yyyy = dt.getFullYear();
    const mm = String(dt.getMonth() + 1).padStart(2, '0');
    const dd = String(dt.getDate()).padStart(2, '0');
    const dateStr = `${yyyy}-${mm}-${dd}`;
    const dayLabel = i === 0 ? 'Hari Ini' : i === 1 ? 'Besok' : days[dt.getDay()];
    const dateLabel = `${dt.getDate()} ${months[dt.getMonth()]}`;

    list.push({ date: dateStr, dayLabel, dateLabel, isToday: i === 0 });
  }
  return list;
}

function renderDateButtons() {
  const grid = document.getElementById('dateButtonsGrid');
  const datePicker = document.getElementById('datePicker');
  if (!grid || !datePicker) return;

  const daysAhead = buildDaysAhead();
  datePicker.value = daysAhead[0].date;

  grid.innerHTML = daysAhead.map((d) => `
    <button
      type="button"
      class="date-select-btn ${d.isToday ? 'active' : ''}"
      data-date="${d.date}"
      onclick="selectDateDirectly('${d.date}', this)"
    >
      <span class="date-btn-day">${escapeHtml(d.dayLabel)}</span>
      <span class="date-btn-num">${escapeHtml(d.dateLabel)}</span>
      <span class="date-btn-avail" id="avail-${d.date}">16 Slot</span>
    </button>
  `).join('');
}

async function loadCourtsFromApi() {
  try {
    const { ok, data } = await apiRequest('/courts');
    if (!ok || !data.success || !Array.isArray(data.data) || data.data.length === 0) {
      return;
    }

    const select = document.getElementById('courtSelect');
    const currentVal = select.value;
    select.innerHTML = data.data.map((c) => `
      <option
        value="${c.id}"
        data-offpeak="${c.off_peak_rate}"
        data-peak="${c.peak_rate}"
        data-desc="${escapeHtml(c.description || '')}"
      >${escapeHtml(c.name)}</option>
    `).join('');

    if (currentVal && Array.from(select.options).some((o) => o.value === currentVal)) {
      select.value = currentVal;
    }
    syncCourtCards();
  } catch (e) {
    console.warn('Gagal memuat master lapangan:', e);
  }
}

function setActiveNav(targetNav) {
  document.querySelectorAll('.site-header .nav-link-item').forEach((link) => {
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
  document.querySelectorAll('.site-header a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', function () {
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
  select.value = String(courtId);
  syncCourtCards();
  loadSchedule();
  loadDaysAvailability();
  updateStepPills(1);
}

function selectDateDirectly(dateStr, btnElement) {
  document.getElementById('datePicker').value = dateStr;
  document.querySelectorAll('.date-select-btn').forEach((b) => b.classList.remove('active'));
  if (btnElement) btnElement.classList.add('active');
  loadSchedule();
  updateStepPills(2);
}

function syncCourtCards() {
  const select = document.getElementById('courtSelect');
  const val = parseInt(select.value, 10);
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

  const desc = opt.getAttribute('data-desc') || '';
  const offPeak = parseInt(opt.getAttribute('data-offpeak'), 10).toLocaleString('id-ID');
  const peak = parseInt(opt.getAttribute('data-peak'), 10).toLocaleString('id-ID');

  document.getElementById('courtInfo').innerHTML = `
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
      <div>
        <div style="font-family: var(--font-display); font-size: 1rem; font-weight: 700; color: var(--text-main);">${escapeHtml(opt.text)}</div>
        <div style="font-size: 0.82rem; color: var(--text-muted); margin-top: 2px;">${escapeHtml(desc)}</div>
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
  const dates = Array.from(dateButtons).map((b) => b.getAttribute('data-date')).filter(Boolean);
  if (dates.length === 0) return;

  try {
    const { ok, data: result } = await apiRequest(`/days-summary?court_id=${courtId}&dates=${dates.join(',')}`);
    if (ok && result.success && result.data) {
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
    console.warn('Gagal memuat ketersediaan slot:', e);
  }
}

async function loadSchedule() {
  const courtId = document.getElementById('courtSelect').value;
  const date = document.getElementById('datePicker').value;
  if (!date) return;

  try {
    const { ok, data: result } = await apiRequest(`/schedule?court_id=${courtId}&date=${date}`);
    if (ok && result.success) {
      renderSlots(result.data.slots, courtId, date);
    }
  } catch (e) {
    console.error('Gagal memuat jadwal:', e);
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

  slots.forEach((slot) => {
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
      <div class="slot-price">Rp ${Number(slot.price).toLocaleString('id-ID')}</div>
      <div class="slot-status-text" style="color: var(--accent-green-text);">Tersedia</div>
    `;
    card.onclick = () => requestLock(courtId, date, slot.hour);
  } else if (slot.status === 'LOCKED') {
    const isMine = (currentLock && currentLock.hour === slot.hour && currentLock.courtId === parseInt(courtId, 10) && currentLock.date === date);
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
      <div class="slot-price" style="text-decoration: line-through; opacity: 0.6;">Rp ${Number(slot.price).toLocaleString('id-ID')}</div>
      <div class="slot-status-text" style="color: var(--danger-red-text);">Sudah Terisi</div>
    `;
    card.onclick = () => showToast(`Slot jam ${slot.timeLabel} sudah terisi.`, 'error');
  }

  return card;
}

async function requestLock(courtId, date, hour) {
  const token = getAuthToken();
  const customer = getStoredCustomer();
  if (!token || !customer) {
    showToast('Silakan login atau daftar akun terlebih dahulu untuk booking.', 'warning');
    setTimeout(() => {
      window.location.href = `/login?reason=booking&redirect=${encodeURIComponent('/#bookingFlowSection')}`;
    }, 450);
    return;
  }

  try {
    const { status, data } = await apiRequest('/locks/acquire', {
      method: 'POST',
      body: {
        court_id: parseInt(courtId, 10),
        date,
        hour,
        token: clientToken
      }
    });

    if (status === 401) {
      renderHeaderAuth();
      showToast(data.message || 'Silakan login kembali.', 'warning');
      window.location.href = `/login?reason=booking&redirect=${encodeURIComponent('/#bookingFlowSection')}`;
      return;
    }

    if (status === 200 && data.success) {
      currentLock = data.lock;
      showToast(`Slot jam ${currentLock.timeLabel} berhasil dikunci selama 5 menit.`, 'success');
      openCheckoutModal(currentLock);
      loadSchedule();
      loadDaysAvailability();
    } else {
      showToast(data.message || 'Gagal mengunci slot.', 'error');
      loadSchedule();
    }
  } catch (e) {
    showToast('Terjadi kesalahan jaringan.', 'error');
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
  document.getElementById('billTotal').innerText = `Rp ${Number(lock.totalPrice).toLocaleString('id-ID')}`;

  const activeUser = getStoredCustomer() || loggedInCustomer;
  const nameInput = document.getElementById('custName');
  const phoneInput = document.getElementById('custPhone');
  if (activeUser) {
    if (nameInput && !nameInput.value.trim()) nameInput.value = activeUser.name || '';
    if (phoneInput && !phoneInput.value.trim()) phoneInput.value = activeUser.phone_number || '';
  }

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
    try {
      await apiRequest('/locks/release', {
        method: 'POST',
        body: {
          court_id: currentLock.courtId,
          date: currentLock.date,
          hour: currentLock.hour,
          token: clientToken
        }
      });
    } catch (e) {}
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
  const payAmount = currentLock.payAmount ?? currentLock.totalPrice;
  document.getElementById('payAmountText').innerText = `Rp ${Number(payAmount).toLocaleString('id-ID')}`;

  try {
    const qrisBox = document.getElementById('qrisContainer');
    qrisBox.innerHTML = '';
    const qrisPayload = `00020101021226680016ID.CO.QRIS.WWW01189360099881234567895204581253033605802ID5914FUTSALHUB6007YOGYA6304${currentLock.hour}${payAmount}`;
    if (typeof window.renderQRCode === 'function') {
      window.renderQRCode('qrisContainer', qrisPayload, 175);
    } else if (typeof window.QRCode === 'function') {
      new window.QRCode(qrisBox, {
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
  btn.innerText = 'Memverifikasi Pembayaran...';

  try {
    const { status, data } = await apiRequest('/bookings/confirm', {
      method: 'POST',
      body: {
        court_id: currentLock.courtId,
        date: currentLock.date,
        hour: currentLock.hour,
        customer_name: name,
        phone_number: phone,
        token: clientToken,
        payment_method: 'QRIS'
      }
    });

    if (status === 401) {
      renderHeaderAuth();
      showToast(data.message || 'Sesi login berakhir. Silakan login kembali.', 'warning');
      window.location.href = `/login?reason=booking&redirect=${encodeURIComponent('/#bookingFlowSection')}`;
      return;
    }

    if (data.success) {
      clearInterval(countdownTimer);
      currentLock = null;
      updateStepPills(5);
      closeModal('paymentModal');
      showToast('Pembayaran lunas berhasil! Membuka E-Tiket resmi...', 'success');
      window.location.href = `/tiket?code=${encodeURIComponent(data.data.bookingCode)}`;
    } else {
      showToast(`Gagal: ${data.message}`, 'error');
      btn.disabled = false;
      btn.innerText = 'Konfirmasi';
    }
  } catch (e) {
    showToast('Terjadi kesalahan jaringan.', 'error');
    btn.disabled = false;
    btn.innerText = 'Konfirmasi';
  }
}

window.closeModal = closeModal;
window.jumpToStep = jumpToStep;
window.selectCourtDirectly = selectCourtDirectly;
window.selectDateDirectly = selectDateDirectly;
window.syncCourtCards = syncCourtCards;
window.updateStepPills = updateStepPills;
window.cancelCurrentLock = cancelCurrentLock;
window.openPaymentModal = openPaymentModal;
window.confirmPaymentOnline = confirmPaymentOnline;

document.addEventListener('DOMContentLoaded', () => {
  initThemeControls();
  const yearEl = document.getElementById('footerYear');
  if (yearEl) yearEl.textContent = String(new Date().getFullYear());

  loggedInCustomer = renderHeaderAuth();
  if (loggedInCustomer) {
    const nameInput = document.getElementById('custName');
    const phoneInput = document.getElementById('custPhone');
    if (nameInput) nameInput.value = loggedInCustomer.name || '';
    if (phoneInput) phoneInput.value = loggedInCustomer.phone_number || '';
  }

  renderDateButtons();
  initNavScrollSpy();
  initStepScrollSpy();
  syncCourtCards();
  loadCourtsFromApi();
  loadSchedule();
  loadDaysAvailability();

  setInterval(loadSchedule, 4000);
  setInterval(loadDaysAvailability, 8000);

  document.querySelectorAll('.modal-overlay').forEach((overlay) => {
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
      document.querySelectorAll('.modal-overlay.active').forEach((modal) => {
        if (modal.id === 'checkoutModal') {
          cancelCurrentLock();
        } else {
          modal.classList.remove('active');
        }
      });
    }
  });
});
